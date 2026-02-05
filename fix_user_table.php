<?php
/**
 * Fix User Table Script
 * This script will:
 * 1. Create the database if it doesn't exist
 * 2. Create the User table if it doesn't exist
 * 3. Update the Type column to include 'buyer' and 'seller' if the table exists
 * 
 * Access via: http://localhost/MLB_03.02_07/fix_user_table.php
 */

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "auc";

// Create connection without selecting database first
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>BidBid Database Fix</h2>";
echo "<p>Fixing User table...</p>";

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "<p>✓ Database '$dbname' created or already exists.</p>";
} else {
    echo "<p>✗ Error creating database: " . $conn->error . "</p>";
}

// Select the database
$conn->select_db($dbname);

// Check if User table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'User'");

if ($tableCheck === false || $tableCheck->num_rows == 0) {
    // Table doesn't exist, create it
    echo "<p>Creating User table...</p>";
    $createTable = "CREATE TABLE User (
        User_ID INT PRIMARY KEY AUTO_INCREMENT,
        Full_Name VARCHAR(100),
        User_name VARCHAR(100) NOT NULL UNIQUE,
        Password VARCHAR(255) NOT NULL,
        Address VARCHAR(255),
        City VARCHAR(100),
        Contact_Number VARCHAR(15),
        status ENUM('active', 'deleted') DEFAULT 'active',
        Email VARCHAR(100) NOT NULL UNIQUE,
        Type ENUM('buyer', 'seller', 'guest', 'admin', 'user') DEFAULT 'buyer'
    )";
    
    if ($conn->query($createTable) === TRUE) {
        echo "<p>✓ User table created successfully.</p>";
    } else {
        echo "<p>✗ Error creating User table: " . $conn->error . "</p>";
    }
} else {
    // Table exists, check and update Type column
    echo "<p>User table exists. Checking Type column...</p>";
    
    // Get current column definition
    $columnCheck = $conn->query("SHOW COLUMNS FROM User WHERE Field = 'Type'");
    if ($columnCheck->num_rows > 0) {
        $column = $columnCheck->fetch_assoc();
        $typeDefinition = $column['Type'];
        
        // Check if 'buyer' and 'seller' are in the ENUM
        if (strpos($typeDefinition, 'buyer') === false || strpos($typeDefinition, 'seller') === false) {
            echo "<p>Updating Type column to include 'buyer' and 'seller'...</p>";
            
            // Modify the column
            $alterTable = "ALTER TABLE User MODIFY Type ENUM('buyer', 'seller', 'guest', 'admin', 'user') DEFAULT 'buyer'";
            
            if ($conn->query($alterTable) === TRUE) {
                echo "<p>✓ Type column updated successfully.</p>";
            } else {
                echo "<p>✗ Error updating Type column: " . $conn->error . "</p>";
            }
        } else {
            echo "<p>✓ Type column already includes 'buyer' and 'seller'.</p>";
        }
    } else {
        echo "<p>⚠ Type column not found. This is unusual.</p>";
    }
}

echo "<hr>";
echo "<h3>Fix Complete!</h3>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Try accessing: <a href='register/god/register.php'>Registration Page</a></li>";
echo "<li>If you want to set up all tables, run: <a href='setup_database.php'>Full Database Setup</a></li>";
echo "</ul>";

$conn->close();
?>

