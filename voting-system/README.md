# Voting System

A secure, modern electronic voting platform built with PHP and MySQL.

## Setup Instructions

### Requirements
- XAMPP / WAMP / MAMP (PHP 7.4+ and MySQL)
- A web browser

### Installation

1. **Copy the project folder** `voting_system` into your web server's root directory:
   - XAMPP: `C:\xampp\htdocs\voting_system`
   - WAMP: `C:\wamp64\www\voting_system`

2. **Create the database**:
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Click "Import" and select the `database.sql` file
   - Or create database `voting_system` and run the SQL manually

3. **Create the uploads folder** (already included, but ensure it exists):
   ```
   voting_system/uploads/
   ```

4. **Access the application**:
   - Homepage: `http://localhost/voting_system/`
   - Admin Login: `http://localhost/voting_system/auth/admin_login.php`

### Default Admin Credentials
- **Username:** admin
- **Password:** admin123

### Folder Structure
```
voting_system/
├── index.php                 # Landing page
├── logout.php                # Logout handler
├── database.sql              # Database schema
├── README.md                 # This file
├── config/
│   └── db.php                # Database connection
├── auth/
│   ├── login.php             # Voter login
│   ├── register.php          # Voter registration
│   └── admin_login.php       # Admin login
├── voter/
│   ├── vote.php              # Voting ballot
│   └── results.php           # Election results
├── admin/
│   ├── dashboard.php         # Admin dashboard
│   └── add_candidate.php     # Add candidate handler
├── assets/
│   └── style.css             # Stylesheet
└── uploads/                  # Candidate photos
```

### Features
- ✅ Voter registration & login
- ✅ One-vote enforcement
- ✅ Multiple positions (President, VP, Secretary General)
- ✅ Candidate photo upload
- ✅ Real-time results with Chart.js bar charts
- ✅ Admin dashboard with stats
- ✅ Add/remove candidates
- ✅ Modern responsive UI design
