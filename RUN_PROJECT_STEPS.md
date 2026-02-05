# Step-by-Step Guide to Run BidBid Project

## Method 1: Using XAMPP (Easiest - Recommended)

### Step 1: Download and Install XAMPP
1. Go to: https://www.apachefriends.org/download.html
2. Download XAMPP for Windows (choose the latest version)
3. Run the installer
4. Install to default location: `C:\xampp`
5. During installation, select:
   - Apache
   - MySQL
   - PHP
   - phpMyAdmin

### Step 2: Start XAMPP Services
1. Open **XAMPP Control Panel** (from Start Menu)
2. Click **Start** button next to **Apache**
3. Click **Start** button next to **MySQL**
4. Both should show green "Running" status

### Step 3: Copy Project to XAMPP
1. Copy your project folder: `MLB_03.02_07`
2. Paste it into: `C:\xampp\htdocs\`
3. Full path should be: `C:\xampp\htdocs\MLB_03.02_07\`

### Step 4: Set Up Database
1. Open your browser
2. Go to: http://localhost/phpmyadmin
3. Click on **"New"** in the left sidebar to create a new database
4. Database name: `auc`
5. Collation: `utf8mb4_general_ci`
6. Click **"Create"**
7. Click on the `auc` database in the left sidebar
8. Click on **"Import"** tab at the top
9. Click **"Choose File"** button
10. Navigate to: `C:\xampp\htdocs\MLB_03.02_07\sql\database.sql`
11. Click **"Go"** button at the bottom
12. Wait for "Import has been successfully finished" message

### Step 5: Access Your Home Page
1. Open your browser
2. Go to: **http://localhost/MLB_03.02_07/**
3. You should see the BidBid home page!

---

## Method 2: Using Standalone PHP (Advanced)

### Step 1: Download PHP
1. Go to: https://windows.php.net/download/
2. Download: **VS16 x64 Non Thread Safe** (ZIP package)
3. Extract the ZIP file to: `C:\php`
4. You should have files like `php.exe` in `C:\php\`

### Step 2: Add PHP to System PATH
1. Press **Windows Key + X**
2. Select **"System"**
3. Click **"Advanced system settings"** (on the right)
4. Click **"Environment Variables"** button
5. Under **"System variables"**, find and select **"Path"**
6. Click **"Edit"** button
7. Click **"New"** button
8. Type: `C:\php`
9. Click **"OK"** on all windows
10. **Close and reopen** your terminal/PowerShell

### Step 3: Verify PHP Installation
1. Open a new PowerShell/Command Prompt
2. Type: `php -v`
3. You should see PHP version information

### Step 4: Install MySQL
1. Download MySQL: https://dev.mysql.com/downloads/installer/
2. Choose "MySQL Installer for Windows"
3. During installation:
   - Set root password (remember this!)
   - Or leave password empty (default)
4. Complete the installation

### Step 5: Set Up Database
1. Open MySQL Command Line Client (from Start Menu)
2. Enter your root password (or press Enter if no password)
3. Run these commands:
   ```sql
   CREATE DATABASE auc;
   USE auc;
   ```
4. Exit MySQL: `exit`
5. Import the database:
   - Open Command Prompt/PowerShell
   - Navigate to your project: `cd "C:\Users\indiw\Downloads\IWTpp (2)\MLB_03.02_07"`
   - Run: `mysql -u root -p auc < sql\database.sql`
   - Enter password when prompted (or just press Enter if no password)

### Step 6: Update Database Connection (if needed)
1. Open: `include\connection.php`
2. If your MySQL password is not empty, update line 4:
   ```php
   $password = "your_password_here";
   ```

### Step 7: Run PHP Server
1. Open PowerShell/Command Prompt
2. Navigate to project folder:
   ```
   cd "C:\Users\indiw\Downloads\IWTpp (2)\MLB_03.02_07"
   ```
3. Start PHP server:
   ```
   php -S localhost:8000
   ```
4. You should see: "Development Server (http://localhost:8000) started"

### Step 8: Access Your Home Page
1. Open your browser
2. Go to: **http://localhost:8000**
3. You should see the BidBid home page!

---

## Quick Test (Current Setup - HTML Only)

Since you already have Python running:

1. **Open your browser**
2. **Go to:** http://localhost:8000
3. You'll see the home page (HTML/CSS only, no PHP features)

**Note:** This won't work for login, registration, or database features. You need PHP for those.

---

## Troubleshooting

### Problem: "Connection failed" error
- **Solution:** Make sure MySQL is running (XAMPP Control Panel → Start MySQL)

### Problem: Page shows "404 Not Found"
- **Solution:** Check the URL path. Should be: `http://localhost/MLB_03.02_07/` (with XAMPP) or `http://localhost:8000` (with PHP server)

### Problem: PHP not found
- **Solution:** Make sure PHP is in your PATH. Restart terminal after adding to PATH.

### Problem: Database import failed
- **Solution:** Make sure database `auc` exists first, then try importing again.

---

## Project Structure
- **Home Page:** `index.php` or `http://localhost:8000/`
- **Login:** `login.php`
- **Register:** `register/god/register.php`
- **Products:** `product.php`
- **Admin:** `admin/adminDashboard.php`

---

## Default Login Credentials
Check the database or `updateHash` folder for password information.


