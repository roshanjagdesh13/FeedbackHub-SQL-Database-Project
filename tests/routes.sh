#!/usr/bin/env bash
set -euo pipefail

base=http://127.0.0.1:8080
tmp=$(mktemp -d)
php -S 127.0.0.1:8080 >"$tmp/php.log" 2>&1 &
server_pid=$!
cleanup() {
  kill "$server_pid" 2>/dev/null || true
  cat "$tmp/php.log"
  rm -f "$tmp/php.log" "$tmp/citizen" "$tmp/admin" "$tmp/response"
  rmdir "$tmp"
}
trap cleanup EXIT

curl --retry 10 --retry-connrefused --retry-delay 1 -fsS "$base/landing.php" -o /dev/null
curl -fsS "$base/register.php" -o /dev/null
curl -fsS "$base/assets/css/main.css" -o /dev/null

assert_route() {
  local expected=$1 pattern=$2
  shift 2
  local status
  status=$(curl -sS -o "$tmp/response" -w '%{http_code}' "$@")
  [[ "$status" == "$expected" ]]
  grep -Fq "$pattern" "$tmp/response"
}

assert_route 200 'My Feedback' -L -c "$tmp/citizen" -b "$tmp/citizen" \
  --data 'email=user@example.com&password=password' "$base/index.php"
assert_route 200 'Login button not working on mobile' -b "$tmp/citizen" "$base/user/my_feedback.php"
assert_route 200 'href="my_feedback.php" class="btn' -b "$tmp/citizen" "$base/user/view_feedback.php?id=1"
assert_route 200 'All Feedback' -L -c "$tmp/admin" -b "$tmp/admin" \
  --data 'email=admin@feedback.com&password=password' "$base/index.php"
assert_route 200 'href="../user/view_feedback.php?id=1"' -b "$tmp/admin" "$base/admin/all_feedback.php"
assert_route 200 'href="../admin/all_feedback.php" class="btn' -b "$tmp/admin" "$base/user/view_feedback.php?id=1"
assert_route 200 'All Feedback' -L -b "$tmp/admin" "$base/user/view_feedback.php?id=99999"

location=$(curl -sS -b "$tmp/citizen" -o /dev/null -w '%{redirect_url}' "$base/admin/all_feedback.php")
[[ "$location" == "$base/index.php" ]]
curl -fsS -L -c "$tmp/admin" -b "$tmp/admin" "$base/includes/logout.php" -o /dev/null
location=$(curl -sS -b "$tmp/admin" -o /dev/null -w '%{redirect_url}' "$base/admin/all_feedback.php")
[[ "$location" == "$base/index.php" ]]
