# 🎯 FeedbackHub - MySQL Database Feedback Management System

A professional, production-ready feedback management system with a modern SaaS design. Built with PHP and MySQL, runs on XAMPP.

---

## 📋 Table of Contents
1. [Quick Start (3 Steps)](#-quick-start-3-steps)
2. [Features](#-features)
3. [Installation Guide](#-installation-guide)
4. [Login Credentials](#-login-credentials)
5. [Project Structure](#-project-structure)
6. [Database Information](#-database-information)
7. [Troubleshooting](#-troubleshooting)
8. [Technologies Used](#-technologies-used)

---

## ⚡ Quick Start (3 Steps)

### 1️⃣ Start XAMPP
- Open **XAMPP Control Panel**
- Click **Start** for **Apache** ✅
- Click **Start** for **MySQL** ✅
  
### 2️⃣ Setup Database
- Open browser → http://localhost/phpmyadmin
- Click **"New"** → Database name: `feedback_system`
- Click **"Create"**
- Select database → Click **"Import"** tab
- Choose file: `feedback_system.sql` from project folder
- Click **"Go"** → Wait for success message ✅

### 3️⃣ Run Application
- Open browser → **http://localhost/feedback_system/landing.php**
- Done! 🎉

---

## ✨ Features

### 🎨 Modern Design
- **Clean SaaS Interface**: Professional indigo/purple gradient design
- **Inter Font**: Industry-standard typography
- **Responsive Layout**: Works perfectly on desktop, tablet, and mobile
- **Smooth Animations**: Hover effects, transitions, and interactive elements

### 👥 User Roles
- **Admin Dashboard**: Complete feedback management with analytics
- **User Portal**: Submit and track personal feedback

### 🔐 Authentication
- Secure login system with bcrypt password hashing
- User registration with database storage
- Session management using PHP sessions

### 📊 Features by Role

#### Admin Features:
- View all feedback submissions from database
- Filter by category, status, and rating
- Search functionality
- Visual analytics with real-time data
- Status management and responses
- User statistics from MySQL

#### User Features:
- Submit new feedback to database
- Track feedback status
- View personal feedback history
- Rate experiences (1-5 stars)
- Categorize feedback
- View admin responses

---

## 📦 Installation Guide

### Prerequisites
Before starting, make sure you have:
- Windows operating system
- Administrator access
- Minimum 2GB free disk space
- Web browser (Chrome, Firefox, Edge, etc.)

### Step 1: Download and Install XAMPP

1. Open your web browser
2. Go to: **https://www.apachefriends.org/**
3. Click "Download" button
4. Select **XAMPP for Windows**
5. Download the latest version (PHP 7.4 or higher recommended)
6. Locate the downloaded file (e.g., `xampp-windows-x64-installer.exe`)
7. **Right-click** → **Run as Administrator**
8. If Windows Security warning appears, click **"Yes"**
9. Follow installation wizard:
   - Click **"Next"**
   - Select components (keep default: Apache, MySQL, PHP, phpMyAdmin)
   - Choose installation folder (default: `C:\xampp`)
   - Click **"Next"** → **"Next"** → **"Finish"**

### Step 2: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **"Start"** button next to **Apache** (should turn green)
3. Click **"Start"** button next to **MySQL** (should turn green)
4. If you see green "Running" status for both → Success! ✅

**Common Issue:** If Apache won't start:
- Port 80 might be in use (by Skype, IIS, etc.)
- Solution: Change Apache port to 8080 in XAMPP config
- Or close applications using port 80

### Step 3: Copy Project to htdocs

1. Open File Explorer
2. Navigate to: `C:\xampp\htdocs\`
3. Copy the entire **`feedback_system`** folder here
4. Final path should be: `C:\xampp\htdocs\feedback_system\`

### Step 4: Create Database and Import SQL

1. Open browser and go to: **http://localhost/phpmyadmin**
2. Click **"New"** in left sidebar (or "Databases" tab)
3. In "Database name" field, type: **`feedback_system`**
4. Select collation: **`utf8mb4_general_ci`** (recommended)
5. Click **"Create"** button
6. You should see success message ✅
7. Click on **`feedback_system`** database in left sidebar (to select it)
8. Click **"Import"** tab at the top
9. Click **"Choose File"** button
10. Navigate to: `C:\xampp\htdocs\feedback_system\`
11. Select file: **`feedback_system.sql`**
12. Click **"Open"**
13. Scroll down and click **"Go"** button
14. Wait for import to complete
15. You should see: **"Import has been successfully finished"** ✅

### Step 5: Verify Database Tables

1. Click on **`feedback_system`** database in left sidebar
2. You should see 4 tables:
   - ✅ `users` (2 users)
   - ✅ `categories` (5 categories)
   - ✅ `feedback` (8 sample entries)
   - ✅ `responses` (3 responses)

### Step 6: Access the Application

1. Open browser
2. Go to: **http://localhost/feedback_system/landing.php**
3. You should see FeedbackHub landing page
4. Click **"Admin Login"** or **"Give Feedback"**
5. Use the login credentials below

---

## 🔐 Login Credentials

### Admin Account
```
Email: admin@feedback.com
Password: password
```
**Access:** Full admin dashboard with analytics, all feedback, status management

### Regular User Account
```
Email: user@example.com
Password: password
```
**Access:** User portal for submitting and tracking feedback

### Or Create New Account
- Click "Create Account" on the login page
- Fill in your details (name, email, password)
- Account will be stored in MySQL database
- Login with your new credentials

---

## 📍 Important URLs

| Page | URL |
|------|-----|
| **Landing Page** | http://localhost/feedback_system/landing.php |
| **Login** | http://localhost/feedback_system/index.php |
| **Register** | http://localhost/feedback_system/register.php |
| **Admin Dashboard** | http://localhost/feedback_system/admin/dashboard.php |
| **User Dashboard** | http://localhost/feedback_system/user/dashboard.php |
| **phpMyAdmin** | http://localhost/phpmyadmin |

---

## 📂 Project Structure

```
feedback_system/
├── landing.php               # Landing page (START HERE)
├── index.php                 # Login page
├── register.php              # Registration page
├── feedback_system.sql       # MySQL database structure
├── includes/
│   ├── db.php               # Database connection
│   └── logout.php           # Logout handler
├── admin/
│   ├── dashboard.php        # Admin dashboard with charts
│   ├── all_feedback.php     # All feedback with filters
│   └── view_feedback.php    # View/respond to feedback
├── user/
│   ├── dashboard.php        # User dashboard
│   ├── submit_feedback.php  # Submit new feedback
│   ├── my_feedback.php      # View user's feedback
│   └── view_feedback.php    # View feedback details
└── assets/
    ├── css/
    │   └── main.css         # Main stylesheet
    └── js/
        └── main.js          # JavaScript utilities
```

---

## 💾 Database Information

### Database Configuration
```php
Host: 127.0.0.1
Database: feedback_system
Username: root
Password: (empty)
Charset: utf8mb4
```

### Database Tables (4 Total)

**1. users** - User accounts and authentication
- Fields: `user_id`, `name`, `email`, `password`, `role`, `created_at`
- 2 demo users included (1 admin, 1 regular user)
- Passwords are hashed with bcrypt

**2. categories** - Feedback categories
- Fields: `category_id`, `name`, `description`, `created_at`
- 5 categories: Bug Report, Feature Request, Improvement Suggestion, Complaint, General Feedback

**3. feedback** - All feedback submissions
- Fields: `feedback_id`, `user_id`, `category_id`, `subject`, `message`, `rating`, `status`, `created_at`
- 8 sample feedback entries with various statuses and ratings

**4. responses** - Admin responses to feedback
- Fields: `response_id`, `feedback_id`, `user_id`, `message`, `created_at`
- Demo responses included

### Change Database Settings
If you need to modify database configuration, edit `includes/db.php`:
```php
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'feedback_system');
```

---

## 🎯 How to Use

### Test Admin Features:
1. Login with admin credentials (admin@feedback.com / password)
2. View dashboard with real-time statistics from database
3. Check charts showing feedback trends and categories
4. Go to "All Feedback" page
5. Use search and filter options
6. Click "View" on any feedback
7. Change status (Pending → In Progress → Resolved)
8. Add response messages to feedback
9. Submit response and verify changes

### Test User Features:
1. Logout and login with user credentials (user@example.com / password)
2. View personal dashboard with your statistics
3. Click "Submit Feedback"
4. Fill in the form:
   - Select category
   - Enter subject and description
   - Choose rating (1-5 stars)
5. Submit feedback (saved to database)
6. Go to "My Feedback" to see your submissions
7. Click "View" to see details and admin responses

### Test Registration:
1. Logout and go to registration page
2. Create new account with your details
3. Account is stored in MySQL database
4. Login with new credentials
5. Submit feedback as new user
6. Track your submissions

---

## 🎨 Design System

### Colors
- **Primary**: Indigo (#6366f1)
- **Secondary**: Purple (#8b5cf6)
- **Success**: Green (#10b981)
- **Warning**: Orange (#f59e0b)
- **Danger**: Red (#ef4444)

### Typography
- **Font**: Inter (Google Fonts)
- **Weights**: 300, 400, 500, 600, 700

### Components
- Modern sidebar navigation
- Professional stat cards
- Interactive charts (Chart.js)
- Clean data tables
- Responsive forms
- Status badges
- Rating stars

---

## �️ Technologies Used

- **PHP 7.4+**: Server-side programming
- **MySQL**: Database management
- **HTML5**: Semantic markup
- **CSS3**: Custom styles with CSS variables
- **JavaScript (ES6+)**: Interactive functionality
- **Chart.js**: Data visualization
- **Font Awesome**: Icons
- **Google Fonts**: Inter typography
- **XAMPP**: Local development environment

---

## ✨ Key Features

### 1. Landing Page
Professional welcome page with:
- Hero section with gradient text
- Feature highlights
- Dashboard preview
- Call-to-action buttons

### 2. Authentication (Database)
- PHP session-based login
- Bcrypt password hashing
- SQL injection protection
- Form validation

### 3. Registration (Database)
- User data stored in MySQL
- Password strength indicator
- Email validation
- Duplicate email check

### 4. Admin Dashboard (Real-time Data)
- Statistics from database queries
- Monthly trend chart
- Category distribution
- Recent feedback from MySQL

### 5. User Dashboard (Personal Data)
- User-specific statistics
- Personal feedback history
- Quick submit access
- Status tracking

### 6. Submit Feedback (Database Insert)
- Saves to MySQL database
- Category association
- Star rating system
- Timestamp tracking

### 7. Feedback Management (CRUD Operations)
- View all feedback (SELECT)
- Update status (UPDATE)
- Add responses (INSERT)
- Filter and search (WHERE clauses)

---

## 🔧 Database Configuration

If you need to change database settings, edit `includes/db.php`:

```php
$host = '127.0.0.1';
$db = 'feedback_system';
$user = 'root';
$pass = '';
```

---

## 📝 Browser Compatibility

Tested and working on:
- ✅ Google Chrome 90+
- ✅ Mozilla Firefox 88+
- ✅ Microsoft Edge 90+
- ✅ Safari 14+
- ✅ Opera 76+

---

## 🎓 Educational Purpose

This project demonstrates:
- PHP + MySQL integration
- Database CRUD operations
- SQL queries and relationships
- User authentication with PHP sessions
- Password hashing (bcrypt)
- Form handling and validation
- Prepared statements (SQL injection prevention)
- Modern web design principles
- Responsive layouts
- Chart.js integration

---

## ⚠️ Important Notes

- **XAMPP Required**: This is a database-driven project
- **Apache Must Run**: PHP requires Apache web server
- **MySQL Must Run**: Database must be running
- **Import SQL**: Don't forget to import `feedback_system.sql`
- **htdocs Location**: Project must be in `C:\xampp\htdocs\`

---

## 🐛 Troubleshooting

### Can't access the site?
- Make sure Apache is running in XAMPP
- Check URL: `http://localhost/feedback_system/landing.php`
- Clear browser cache

### Database connection error?
- Make sure MySQL is running in XAMPP
- Check if database `feedback_system` exists
- Verify `includes/db.php` configuration

### Login not working?
- Make sure you imported `feedback_system.sql`
- Use correct credentials (see Login Credentials section)
- Check PHP session settings

### Page shows PHP code?
- Apache is not running
- Open XAMPP Control Panel and start Apache

---

## 📄 License

This project is open source and available for educational and commercial use.

---

## 🎉 Enjoy!

Your MySQL-based feedback management system is ready to use!

**Start Here**: 
1. Start XAMPP
2. Import database
3. Open `http://localhost/feedback_system/landing.php`

---

**Version**: 3.0 - PHP + MySQL Edition  
**Last Updated**: September 2026  
**Status**: ✅ Production Ready


---

## 📄 License

This project is open source and available for educational and commercial use.

---

## 🎉 You're Ready!

Your MySQL-based feedback management system is ready to use on XAMPP!

**Quick Checklist:**
- ✅ XAMPP installed with Apache and MySQL running
- ✅ Project copied to `C:\xampp\htdocs\feedback_system\`
- ✅ Database `feedback_system` created and SQL imported
- ✅ Access: http://localhost/feedback_system/landing.php

**Enjoy your FeedbackHub application!** 🚀

---

**Version:** 3.0 - PHP + MySQL Edition  
**Last Updated:** September 2026  
**Status:** ✅ Production Ready for XAMPP
