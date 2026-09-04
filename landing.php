
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeedbackHub - Your Voice Helps Us Improve</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #ffffff;
            color: #1a1a1a;
            line-height: 1.6;
        }

        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e5e7eb;
            z-index: 1000;
            padding: 0 5%;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
            font-weight: 700;
            color: #6366f1;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .btn-login {
            padding: 0.7rem 1.5rem;
            background: #f3f4f6;
            border: none;
            border-radius: 8px;
            color: #1f2937;
            font-weight: 600;
            text-decoration: none;
        }

        .hero {
            margin-top: 80px;
            padding: 100px 5% 80px;
            text-align: center;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-primary {
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="landing.php" class="logo">
                <div class="logo-icon"><i class="fas fa-comments"></i></div>
                FeedbackHub
            </a>
            <a href="index.php" class="btn-login">Admin Login</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Your Voice <span class="hero-gradient">Helps Us Improve</span></h1>
        <p style="font-size: 1.25rem; color: #6b7280; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Share your feedback easily and help us build better products and services together.
        </p>
        <div style="margin-bottom: 3rem;">
            <a href="register.php" class="btn-primary">Give Feedback</a>
            <a href="index.php" class="btn-primary" style="background: white; color: #6366f1; border: 2px solid #e5e7eb;">Admin Login</a>
        </div>
        
        <!-- Dashboard Preview -->
        <div style="max-width: 1100px; margin: 0 auto; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px -12px rgba(99,102,241,0.3); border: 1px solid #e5e7eb; background: white;">
            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 700' style="width: 100%; display: block;">
                <!-- Background -->
                <rect fill='#f8fafc' width='1200' height='700'/>
                
                <!-- Sidebar -->
                <rect fill='#ffffff' x='0' y='0' width='280' height='700'/>
                <rect fill='#e5e7eb' x='280' y='0' width='1' height='700'/>
                
                <!-- Sidebar Header -->
                <g transform='translate(140, 40)'>
                    <!-- Logo Circle -->
                    <circle fill='url(#logoGradient)' cx='0' cy='0' r='28'/>
                    <text x='0' y='7' font-family='Inter, sans-serif' font-size='20' font-weight='700' fill='#ffffff' text-anchor='middle'>F</text>
                </g>
                <text x='140' y='95' font-family='Inter, sans-serif' font-size='20' font-weight='700' fill='#1e293b' text-anchor='middle'>FeedbackHub</text>
                <text x='140' y='115' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle'>ADMIN PANEL</text>
                
                <!-- Navigation Items -->
                <g transform='translate(0, 150)'>
                    <!-- Active Item -->
                    <rect fill='#ede9ff' x='20' y='0' width='240' height='44' rx='10'/>
                    <rect fill='#6366f1' x='20' y='0' width='4' height='44' rx='2'/>
                    <circle fill='#6366f1' cx='50' cy='22' r='10'/>
                    <path fill='#ffffff' d='M48,20 L48,24 L52,24 L52,20 Z M46,18 L46,26 L54,26 L54,18 Z' transform='translate(0, 0)'/>
                    <text x='70' y='27' font-family='Inter, sans-serif' font-size='14' font-weight='600' fill='#6366f1'>Dashboard</text>
                    
                    <!-- Other Items -->
                    <circle fill='#cbd5e1' cx='50' cy='82' r='10'/>
                    <text x='70' y='87' font-family='Inter, sans-serif' font-size='14' font-weight='500' fill='#64748b'>All Feedback</text>
                    
                    <circle fill='#cbd5e1' cx='50' cy='132' r='10'/>
                    <text x='70' y='137' font-family='Inter, sans-serif' font-size='14' font-weight='500' fill='#64748b'>Users</text>
                    
                    <circle fill='#cbd5e1' cx='50' cy='182' r='10'/>
                    <text x='70' y='187' font-family='Inter, sans-serif' font-size='14' font-weight='500' fill='#64748b'>Categories</text>
                    
                    <circle fill='#cbd5e1' cx='50' cy='232' r='10'/>
                    <text x='70' y='237' font-family='Inter, sans-serif' font-size='14' font-weight='500' fill='#64748b'>Reports</text>
                </g>
                
                <!-- User Profile at Bottom -->
                <g transform='translate(0, 620)'>
                    <rect fill='#f8fafc' x='20' y='0' width='240' height='60' rx='12'/>
                    <circle fill='url(#avatarGradient)' cx='50' cy='30' r='20'/>
                    <text x='50' y='37' font-family='Inter, sans-serif' font-size='16' font-weight='700' fill='#ffffff' text-anchor='middle'>A</text>
                    <text x='80' y='26' font-family='Inter, sans-serif' font-size='13' font-weight='600' fill='#1e293b'>Admin User</text>
                    <text x='80' y='42' font-family='Inter, sans-serif' font-size='11' fill='#64748b'>Administrator</text>
                </g>
                
                <!-- Main Content Area -->
                <rect fill='#ffffff' x='280' y='0' width='920' height='700'/>
                
                <!-- Top Bar -->
                <rect fill='#ffffff' x='280' y='0' width='920' height='80'/>
                <rect fill='#e5e7eb' x='280' y='80' width='920' height='1'/>
                <g transform='translate(310, 30)'>
                    <circle fill='#6366f1' opacity='0.1' cx='12' cy='12' r='12'/>
                    <path fill='#6366f1' d='M10,10 L10,14 L14,14 L14,10 Z M8,8 L8,16 L16,16 L16,8 Z'/>
                    <text x='35' y='17' font-family='Inter, sans-serif' font-size='18' font-weight='700' fill='#1e293b'>Dashboard Overview</text>
                </g>
                <text x='1100' y='47' font-family='Inter, sans-serif' font-size='12' fill='#94a3b8' text-anchor='end'>Fri, 03 Sep 2026</text>
                
                <!-- Stat Cards -->
                <g transform='translate(310, 110)'>
                    <!-- Card 1 - Total Feedback -->
                    <rect fill='#ffffff' x='0' y='0' width='200' height='110' rx='14' style='filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08))'/>
                    <rect fill='#ede9ff' x='20' y='20' width='56' height='56' rx='14'/>
                    <g transform='translate(48, 48)'>
                        <circle fill='#6366f1' cx='0' cy='0' r='16'/>
                        <path fill='#ffffff' d='M-6,-2 L-2,-2 L-2,2 L2,2 L2,6 L6,6 L6,-6 L-6,-6 Z' transform='scale(0.6)'/>
                    </g>
                    <text x='20' y='100' font-family='Inter, sans-serif' font-size='32' font-weight='700' fill='#1e293b'>248</text>
                    <text x='90' y='95' font-family='Inter, sans-serif' font-size='11' font-weight='600' fill='#10b981'>+12%</text>
                    <text x='20' y='105' font-family='Inter, sans-serif' font-size='13' fill='#64748b' dy='8'>Total Feedback</text>
                    
                    <!-- Card 2 - Pending -->
                    <rect fill='#ffffff' x='215' y='0' width='200' height='110' rx='14' style='filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08))'/>
                    <rect fill='#fef3c7' x='235' y='20' width='56' height='56' rx='14'/>
                    <g transform='translate(263, 48)'>
                        <circle fill='#f59e0b' cx='0' cy='0' r='16'/>
                        <circle fill='#ffffff' cx='0' cy='0' r='8' stroke='#ffffff' stroke-width='2' fill='none'/>
                        <line x1='0' y1='0' x2='0' y2='-5' stroke='#ffffff' stroke-width='2' stroke-linecap='round'/>
                    </g>
                    <text x='235' y='100' font-family='Inter, sans-serif' font-size='32' font-weight='700' fill='#1e293b'>42</text>
                    <text x='235' y='105' font-family='Inter, sans-serif' font-size='13' fill='#64748b' dy='8'>Pending Review</text>
                    
                    <!-- Card 3 - Resolved -->
                    <rect fill='#ffffff' x='430' y='0' width='200' height='110' rx='14' style='filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08))'/>
                    <rect fill='#d1fae5' x='450' y='20' width='56' height='56' rx='14'/>
                    <g transform='translate(478, 48)'>
                        <circle fill='#10b981' cx='0' cy='0' r='16'/>
                        <path fill='#ffffff' d='M-6,-2 L-2,4 L6,-6' stroke='#ffffff' stroke-width='2.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/>
                    </g>
                    <text x='450' y='100' font-family='Inter, sans-serif' font-size='32' font-weight='700' fill='#1e293b'>186</text>
                    <text x='545' y='95' font-family='Inter, sans-serif' font-size='11' font-weight='600' fill='#10b981'>+8%</text>
                    <text x='450' y='105' font-family='Inter, sans-serif' font-size='13' fill='#64748b' dy='8'>Resolved</text>
                    
                    <!-- Card 4 - Rating -->
                    <rect fill='#ffffff' x='645' y='0' width='200' height='110' rx='14' style='filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08))'/>
                    <rect fill='#dbeafe' x='665' y='20' width='56' height='56' rx='14'/>
                    <g transform='translate(693, 48)'>
                        <circle fill='#3b82f6' cx='0' cy='0' r='16'/>
                        <path fill='#ffffff' d='M0,-8 L2,-2 L8,-2 L3,2 L5,8 L0,4 L-5,8 L-3,2 L-8,-2 L-2,-2 Z' transform='scale(0.7)'/>
                    </g>
                    <text x='665' y='100' font-family='Inter, sans-serif' font-size='32' font-weight='700' fill='#1e293b'>4.2</text>
                    <text x='665' y='105' font-family='Inter, sans-serif' font-size='13' fill='#64748b' dy='8'>Avg Rating</text>
                </g>
                
                <!-- Charts Section -->
                <g transform='translate(310, 250)'>
                    <!-- Trend Chart Card -->
                    <rect fill='#ffffff' x='0' y='0' width='555' height='380' rx='14' style='filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08))'/>
                    <text x='20' y='30' font-family='Inter, sans-serif' font-size='15' font-weight='600' fill='#1e293b'>Monthly Feedback Trend</text>
                    <text x='535' y='30' font-family='Inter, sans-serif' font-size='12' fill='#6366f1' text-anchor='end'>View Details →</text>
                    
                    <!-- Chart Grid -->
                    <line x1='40' y1='340' x2='515' y2='340' stroke='#e5e7eb' stroke-width='1'/>
                    <line x1='40' y1='280' x2='515' y2='280' stroke='#f1f5f9' stroke-width='1'/>
                    <line x1='40' y1='220' x2='515' y2='220' stroke='#f1f5f9' stroke-width='1'/>
                    <line x1='40' y1='160' x2='515' y2='160' stroke='#f1f5f9' stroke-width='1'/>
                    <line x1='40' y1='100' x2='515' y2='100' stroke='#f1f5f9' stroke-width='1'/>
                    <line x1='40' y1='70' x2='40' y2='340' stroke='#e5e7eb' stroke-width='1'/>
                    
                    <!-- Bar Chart -->
                    <rect fill='url(#barGradient1)' x='75' y='200' width='50' height='140' rx='6'/>
                    <rect fill='url(#barGradient2)' x='150' y='170' width='50' height='170' rx='6'/>
                    <rect fill='url(#barGradient1)' x='225' y='160' width='50' height='180' rx='6'/>
                    <rect fill='url(#barGradient2)' x='300' y='140' width='50' height='200' rx='6'/>
                    <rect fill='url(#barGradient1)' x='375' y='120' width='50' height='220' rx='6'/>
                    <rect fill='url(#barGradient2)' x='450' y='150' width='50' height='190' rx='6'/>
                    
                    <!-- Month Labels -->
                    <text x='100' y='360' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle' font-weight='500'>Jul</text>
                    <text x='175' y='360' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle' font-weight='500'>Aug</text>
                    <text x='250' y='360' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle' font-weight='500'>Sep</text>
                    <text x='325' y='360' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle' font-weight='500'>Oct</text>
                    <text x='400' y='360' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle' font-weight='500'>Nov</text>
                    <text x='475' y='360' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle' font-weight='500'>Dec</text>
                    
                    <!-- Category Donut Card -->
                    <rect fill='#ffffff' x='575' y='0' width='270' height='380' rx='14' style='filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08))'/>
                    <text x='595' y='30' font-family='Inter, sans-serif' font-size='15' font-weight='600' fill='#1e293b'>Categories</text>
                    
                    <!-- Donut Chart -->
                    <g transform='translate(710, 160)'>
                        <!-- Donut segments -->
                        <circle fill='none' stroke='#6366f1' stroke-width='35' r='55' stroke-dasharray='100 275' stroke-dashoffset='0'/>
                        <circle fill='none' stroke='#8b5cf6' stroke-width='35' r='55' stroke-dasharray='80 295' stroke-dashoffset='-100' transform='rotate(0)'/>
                        <circle fill='none' stroke='#10b981' stroke-width='35' r='55' stroke-dasharray='60 315' stroke-dashoffset='-180' transform='rotate(0)'/>
                        <circle fill='none' stroke='#f59e0b' stroke-width='35' r='55' stroke-dasharray='50 325' stroke-dashoffset='-240' transform='rotate(0)'/>
                        <circle fill='none' stroke='#ef4444' stroke-width='35' r='55' stroke-dasharray='45 330' stroke-dashoffset='-290' transform='rotate(0)'/>
                        
                        <!-- Center Circle -->
                        <circle fill='#ffffff' cx='0' cy='0' r='40'/>
                        <text x='0' y='0' font-family='Inter, sans-serif' font-size='24' font-weight='700' fill='#1e293b' text-anchor='middle' dy='8'>248</text>
                        <text x='0' y='20' font-family='Inter, sans-serif' font-size='11' fill='#94a3b8' text-anchor='middle'>Total</text>
                    </g>
                    
                    <!-- Legend -->
                    <g transform='translate(595, 280)'>
                        <circle fill='#6366f1' cx='0' cy='0' r='5'/>
                        <text x='15' y='4' font-family='Inter, sans-serif' font-size='12' fill='#64748b'>Bug Reports</text>
                        <text x='220' y='4' font-family='Inter, sans-serif' font-size='12' font-weight='600' fill='#1e293b' text-anchor='end'>62</text>
                        
                        <circle fill='#8b5cf6' cx='0' cy='25' r='5'/>
                        <text x='15' y='29' font-family='Inter, sans-serif' font-size='12' fill='#64748b'>Features</text>
                        <text x='220' y='29' font-family='Inter, sans-serif' font-size='12' font-weight='600' fill='#1e293b' text-anchor='end'>75</text>
                        
                        <circle fill='#10b981' cx='0' cy='50' r='5'/>
                        <text x='15' y='54' font-family='Inter, sans-serif' font-size='12' fill='#64748b'>Suggestions</text>
                        <text x='220' y='54' font-family='Inter, sans-serif' font-size='12' font-weight='600' fill='#1e293b' text-anchor='end'>45</text>
                        
                        <circle fill='#f59e0b' cx='0' cy='75' r='5'/>
                        <text x='15' y='79' font-family='Inter, sans-serif' font-size='12' fill='#64748b'>Complaints</text>
                        <text x='220' y='79' font-family='Inter, sans-serif' font-size='12' font-weight='600' fill='#1e293b' text-anchor='end'>38</text>
                    </g>
                </g>
                
                <!-- Gradients -->
                <defs>
                    <linearGradient id='logoGradient' x1='0%' y1='0%' x2='100%' y2='100%'>
                        <stop offset='0%' style='stop-color:#6366f1;stop-opacity:1' />
                        <stop offset='100%' style='stop-color:#8b5cf6;stop-opacity:1' />
                    </linearGradient>
                    <linearGradient id='avatarGradient' x1='0%' y1='0%' x2='100%' y2='100%'>
                        <stop offset='0%' style='stop-color:#6366f1;stop-opacity:1' />
                        <stop offset='100%' style='stop-color:#8b5cf6;stop-opacity:1' />
                    </linearGradient>
                    <linearGradient id='barGradient1' x1='0%' y1='0%' x2='0%' y2='100%'>
                        <stop offset='0%' style='stop-color:#6366f1;stop-opacity:1' />
                        <stop offset='100%' style='stop-color:#8b5cf6;stop-opacity:1' />
                    </linearGradient>
                    <linearGradient id='barGradient2' x1='0%' y1='0%' x2='0%' y2='100%'>
                        <stop offset='0%' style='stop-color:#8b5cf6;stop-opacity:1' />
                        <stop offset='100%' style='stop-color:#6366f1;stop-opacity:1' />
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section style="padding: 100px 5%; background: #f9fafb;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; color: #1a1a1a;">
                    Everything You Need
                </h2>
                <p style="font-size: 1.1rem; color: #6b7280; max-width: 600px; margin: 0 auto;">
                    A complete feedback management system designed for efficiency and ease of use
                </p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <!-- Feature 1 -->
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="fas fa-paper-plane" style="color: white; font-size: 22px;"></i>
                    </div>
                    <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: #1a1a1a;">Easy Feedback Submission</h3>
                    <p style="color: #6b7280; line-height: 1.7;">Submit feedback quickly with an intuitive form, rating system, and category organization.</p>
                </div>
                
                <!-- Feature 2 -->
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="fas fa-folder-open" style="color: white; font-size: 22px;"></i>
                    </div>
                    <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: #1a1a1a;">Organized Management</h3>
                    <p style="color: #6b7280; line-height: 1.7;">Filter, search, and manage all feedback in one centralized dashboard with status tracking.</p>
                </div>
                
                <!-- Feature 3 -->
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="fas fa-chart-line" style="color: white; font-size: 22px;"></i>
                    </div>
                    <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 12px; color: #1a1a1a;">Detailed Analytics</h3>
                    <p style="color: #6b7280; line-height: 1.7;">Track trends, monitor ratings, and gain insights with powerful visual analytics and reports.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section style="padding: 80px 5%; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2 style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 1rem;">
                Ready to Get Started?
            </h2>
            <p style="font-size: 1.1rem; color: rgba(255,255,255,0.9); margin-bottom: 2rem;">
                Join us today and help us improve our products and services
            </p>
            <a href="register.php" style="padding: 1rem 2.5rem; background: white; color: #6366f1; border-radius: 12px; font-weight: 600; text-decoration: none; display: inline-block; font-size: 1.1rem;">
                Create Free Account <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #1a1a1a; color: rgba(255,255,255,0.7); padding: 40px 5%; text-align: center;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 20px;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-comments" style="color: white; font-size: 20px;"></i>
                </div>
                <span style="font-size: 1.5rem; font-weight: 700; color: white;">FeedbackHub</span>
            </div>
            <p style="margin-bottom: 20px; font-size: 0.9rem;">Professional Feedback Management System</p>
            <p style="font-size: 0.85rem; opacity: 0.6;">&copy; 2026 FeedbackHub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
