# BidBid Project Setup Guide

## Prerequisites

To run this PHP project, you need:

1. **PHP** (version 7.4 or higher)
2. **MySQL** (or MariaDB)
3. **Web Server** (Apache/Nginx) OR PHP built-in server

## Installation Options

### Option 1: XAMPP (Recommended for Windows)

1. Download and install XAMPP from: https://www.apachefriends.org/
2. Start Apache and MySQL from XAMPP Control Panel
3. Copy this project folder to `C:\xampp\htdocs\`
4. Open phpMyAdmin (http://localhost/phpmyadmin)
5. Import the database:
   - Create a new database named `auc`
   - Import the file: `sql/database.sql`

### Option 2: WAMP

1. Download and install WAMP from: https://www.wampserver.com/
2. Start WAMP services
3. Copy this project folder to `C:\wamp64\www\`
4. Follow the same database setup as Option 1

### Option 3: Standalone PHP

1. Install PHP from: https://windows.php.net/download/
2. Install MySQL from: https://dev.mysql.com/downloads/installer/
3. Add PHP to your system PATH
4. Set up the database using MySQL command line or phpMyAdmin

## Database Setup

1. Make sure MySQL is running
2. Create the database:
   ```sql
   CREATE DATABASE auc;
   ```
3. Import the database schema:
   - Use phpMyAdmin: Import `sql/database.sql`
   - Or use command line: `mysql -u root -p auc < sql/database.sql`

## Database Configuration

The database connection is configured in `include/connection.php`:
- **Server**: localhost
- **Username**: root
- **Password**: (empty by default)
- **Database**: auc

If your MySQL setup uses different credentials, update `include/connection.php`.

## Running the Project

### Using PHP Built-in Server (if PHP is in PATH):

```bash
php -S localhost:8000
```

Then open your browser and go to: `http://localhost:8000`

### Using XAMPP:

1. Place project in `C:\xampp\htdocs\MLB_03.02_07\`
2. Access via: `http://localhost/MLB_03.02_07/`

### Using WAMP:

1. Place project in `C:\wamp64\www\MLB_03.02_07\`
2. Access via: `http://localhost/MLB_03.02_07/`

## Default Accounts

Based on the database.sql file, the following accounts are created:

- **Admin**: mithun789coc@gmail.com
- **Seller**: kaveenkalhara169@gmail.com
- **Customer Support**: trishankavishwara@gmail.com
- **Complaint Officer**: biyuni2001@gmail.com
- **User**: himasha2002@gmail.com

Note: Passwords are hashed in the database. You may need to reset them or check the updateHash folder for password updates.

## Troubleshooting

1. **PHP not found**: Make sure PHP is installed and added to system PATH
2. **Database connection error**: Check if MySQL is running and credentials are correct
3. **Page not loading**: Verify the web server is running and the project is in the correct directory


