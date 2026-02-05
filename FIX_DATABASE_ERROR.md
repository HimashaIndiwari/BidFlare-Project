# Fix: "Table 'auc.user' doesn't exist" Error

## Problem
The database tables haven't been created yet. You need to import the database schema.

## Solution - Method 1: Using phpMyAdmin (Easiest)

1. **Open phpMyAdmin**: http://localhost/phpmyadmin
2. **Click "New"** in the left sidebar
3. **Create database**:
   - Database name: `auc`
   - Collation: `utf8mb4_general_ci`
   - Click **"Create"**
4. **Select the `auc` database** (click on it in left sidebar)
5. **Click "Import" tab** at the top
6. **Choose file**: Click "Choose File" button
7. **Navigate to**: `C:\xampp\htdocs\MLB_03.02_07\sql\database.sql`
8. **Click "Go"** button at the bottom
9. **Wait for success message**: "Import has been successfully finished"
10. **Done!** Now try accessing your registration page again

## Solution - Method 2: Using Setup Script

1. **Open in browser**: http://localhost/MLB_03.02_07/setup_database.php
2. **Wait for setup to complete**
3. **Delete setup_database.php** file for security
4. **Try registration again**

## Solution - Method 3: Using MySQL Command Line

1. **Open Command Prompt**
2. **Navigate to project folder**:
   ```
   cd C:\xampp\htdocs\MLB_03.02_07
   ```
3. **Run MySQL import**:
   ```
   C:\xampp\mysql\bin\mysql.exe -u root -p auc < sql\database.sql
   ```
   (Press Enter when asked for password, or enter your MySQL password)
4. **Done!**

## Verify Database Setup

After setup, you should have these tables:
- ✅ User
- ✅ Seller
- ✅ Product
- ✅ Bid
- ✅ Admin
- ✅ Complaint_Officer
- ✅ Customer_Support_Agent
- ✅ Payment
- ✅ User_Complains
- ✅ Seller_Complains
- ✅ User_Reply

## Check if Database Exists

1. Go to: http://localhost/phpmyadmin
2. Look for `auc` database in the left sidebar
3. Click on it to see tables

## Still Having Issues?

1. **Check MySQL is running**: XAMPP Control Panel → MySQL should be "Running"
2. **Check database name**: Should be exactly `auc` (lowercase)
3. **Check connection.php**: Make sure database name matches
4. **Try restarting**: Stop and start MySQL in XAMPP Control Panel

