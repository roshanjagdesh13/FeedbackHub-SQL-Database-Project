"""HTTP route regression against fresh, synthetic database only."""
import http.cookiejar
import os
import re
import secrets
import subprocess
import tempfile
import time
import urllib.parse
import urllib.request
import urllib.error

base = 'http://127.0.0.1:' + os.getenv('FEEDBACKHUB_TEST_PORT', '8080')
password = secrets.token_urlsafe(20)
email = 'citizen@example.test'
admin = 'admin@example.test'
checks = 0
def client():
    jar = http.cookiejar.CookieJar()
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar)), jar
def fetch(opener, path, fields=None):
    req = urllib.request.Request(base + path, data=None if fields is None else urllib.parse.urlencode(fields).encode())
    try:
        with opener.open(req, timeout=10) as r:
            return r.status, r.read().decode(), r.geturl()
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode(), e.geturl()
def check(result, status, text='', suffix=''):
    global checks
    code, body, url = result
    assert code == status and text in body and url.endswith(suffix), (code, status, text, url, suffix)
    checks += 1
    return body
def token(body):
    return re.search(r'name="csrf" value="([^"]+)"',body)[1]
def post(op, path, fields):
    fields = {**fields,'csrf': token(check(fetch(op,path),200))}
    return fetch(op,path,fields)
with tempfile.TemporaryFile() as logs:
    server=subprocess.Popen(['php','-S',base.split('//')[1]],stdout=logs,stderr=logs)
    try:
        anon,_=client()
        for i in range(40):
            try: check(fetch(anon,'/landing.php'),200); break
            except (urllib.error.URLError, OSError): time.sleep(.15)
        else: raise RuntimeError("PHP server did not start")
        check(fetch(anon,'/assets/css/main.css'),200)
        check(fetch(anon,'/index.php'),200,'Sign In')
        check(fetch(anon,'/register.php'),200)
        check(fetch(anon,'/register.php',{'name':'Citizen'}),403)
        fields={'name':'Synthetic Citizen','email':email,'password':password,'confirm_password':password}
        check(post(anon,'/register.php',fields),200,'Registration successful')
        check(post(anon,'/register.php',fields),422,'Email already registered')
        check(post(anon,'/register.php',{**fields,'name':'oops','email':'wrong'}),422)
        check(fetch(anon,'/index.php',{'email':email,'password':password}),403)
        check(post(anon,'/index.php',{'email':email,'password':'invalid'}),200,'Invalid email or password')
        citizen,jar=client()
        login_page=check(fetch(citizen,'/index.php'),200)
        sid_before=next(x.value for x in jar if x.name=='PHPSESSID')
        check(fetch(citizen,'/index.php',{'email':email,'password':password,'csrf':token(login_page)}),200,'My Feedback')
        assert next(x.value for x in jar if x.name=='PHPSESSID') != sid_before
        checks+=1
        check(fetch(citizen,'/admin/all_feedback.php'),200,'My Feedback',suffix='/user/dashboard.php')
        feedback={'category':'1','rating':'5','subject':'Submission smoke test','message':'Feedback message'}
        check(fetch(citizen,'/user/submit_feedback.php',feedback),403)
        check(post(citizen,'/user/submit_feedback.php',{**feedback,'rating':'6'}),422,'select a rating from 1 to 5')
        check(post(citizen,'/user/submit_feedback.php',{**feedback,'category':'99999'}),422,'Choose an available category')
        check(post(citizen,'/user/submit_feedback.php',feedback),200,'Your feedback has been submitted')
        body=check(fetch(citizen,'/user/my_feedback.php'),200,'Submission smoke test')
        assert body.count('Submission smoke test')==1
        checks+=1
        check(fetch(citizen,'/user/view_feedback.php?id=1'),200,'href="my_feedback.php" class="btn')
        other,_=client()
        other_fields={**fields,'name':'Second Citizen','email':'other@example.test'}
        check(post(other,'/register.php',other_fields),200,'Registration successful')
        check(post(other,'/index.php',{'email':other_fields['email'],'password':password}),200,'My Feedback')
        other_view=check(fetch(other,'/user/view_feedback.php?id=1'),200,'My Feedback',suffix='/user/my_feedback.php')
        assert 'Submission smoke test' not in other_view
        checks+=1
        check(fetch(citizen,'/includes/logout.php'),405)
        env={**os.environ,'FEEDBACKHUB_ADMIN_EMAIL':admin,'FEEDBACKHUB_ADMIN_PASSWORD':password}
        subprocess.run(['php','includes/create_admin.php'],env=env,check=True)
        staff,_=client()
        check(post(staff,'/index.php',{'email':admin,'password':password}),200,'All Feedback')
        check(fetch(staff,'/admin/all_feedback.php'),200,'href="../user/view_feedback.php?id=1"')
        check(fetch(staff,'/admin/all_feedback.php?search=Submission'),200,'Submission smoke test')
        check(fetch(staff,'/admin/all_feedback.php?search=Absent-test-string'),200)
        check(fetch(staff,'/user/view_feedback.php?id=1'),200,'href="../admin/all_feedback.php" class="btn')
        check(fetch(staff,'/user/view_feedback.php?id=99999'),200,'All Feedback')
        csrf=token(check(fetch(staff,'/admin/all_feedback.php'),200))
        check(fetch(staff,'/includes/logout.php',{'csrf':csrf}),200,'Sign In')
        check(fetch(staff,'/admin/all_feedback.php'),200,'Sign In')
        print(f'{checks} route and session assertions passed')
    finally:
        server.terminate()
        server.wait(timeout=5)
        if not __import__('sys').exc_info()[0]: pass
        else:
            logs.seek(0)
            print(logs.read().decode(errors='replace'))
