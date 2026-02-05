# Quick Start Guide - Run Home Page

## Current Status
A Python HTTP server is running on port 8000, but it won't execute PHP code.

**To view the home page (HTML only):** Open http://localhost:8000 in your browser

## To Run PHP Properly

### Option 1: Portable PHP (Fastest - No Installation)
1. Download PHP from: https://windows.php.net/download/
   - Choose "VS16 x64 Non Thread Safe" ZIP package
   - Extract to `C:\php` (or any folder)
2. Add PHP to PATH:
   - Press Win + X, select "System"
   - Click "Advanced system settings"
   - Click "Environment Variables"
   - Under "System variables", find "Path" and click "Edit"
   - Click "New" and add: `C:\php`
3. Restart your terminal/PowerShell
4. Run: `php -S localhost:8000`
5. Open: http://localhost:8000

### Option 2: XAMPP (Easiest - Full Stack)
1. Download XAMPP: https://www.apachefriends.org/download.html
2. Install and start Apache from XAMPP Control Panel
3. Copy this project to `C:\xampp\htdocs\MLB_03.02_07\`
4. Access: http://localhost/MLB_03.02_07/

### Option 3: Use Existing PHP (If you have it)
If PHP is installed but not in PATH, find it and run:
```
C:\path\to\php.exe -S localhost:8000
```

## Database Setup (Required for Full Functionality)
1. Install MySQL or use XAMPP's MySQL
2. Create database: `auc`
3. Import: `sql/database.sql`

## Stop Current Server
Press Ctrl+C in the terminal where the Python server is running.


