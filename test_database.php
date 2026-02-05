<?php
/**
 * Database Test and Auto-Fix Script
 * This will test the connection and create the User table if needed
 * Access: http://localhost/MLB_03.02_07/test_database.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "auc";

echo "<h1>Database Connection Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0; }
    .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0; }
    .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 10px 0; }
    pre { background: #fff; padding: 10px; border-radius: 5px; overflow-x: auto; }
</style>";

// Step 1: Test MySQL Connection
echo "<h2>Step 1: Testing MySQL Connection</h2>";
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("<div class='error'><strong>❌ Connection Failed:</strong> " . $conn->connect_error . "</div>");
}
echo "<div class='success'>✓ MySQL connection successful!</div>";

// Step 2: Create Database
echo "<h2>Step 2: Creating Database</h2>";
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "<div class='success'>✓ Database '$dbname' created or already exists.</div>";
} else {
    echo "<div class='error'>❌ Error creating database: " . $conn->error . "</div>";
}

// Step 3: Select Database
$conn->select_db($dbname);
echo "<div class='success'>✓ Selected database '$dbname'</div>";

// Step 4: Check if User table exists
echo "<h2>Step 3: Checking User Table</h2>";
$tableCheck = $conn->query("SHOW TABLES LIKE 'User'");

if ($tableCheck && $tableCheck->num_rows > 0) {
    echo "<div class='info'>ℹ User table already exists.</div>";
    
    // Check table structure
    $columns = $conn->query("SHOW COLUMNS FROM User");
    echo "<h3>Current Table Structure:</h3><pre>";
    while ($col = $columns->fetch_assoc()) {
        echo $col['Field'] . " - " . $col['Type'] . "\n";
    }
    echo "</pre>";
    
    // Check Type column
    $typeCheck = $conn->query("SHOW COLUMNS FROM User WHERE Field = 'Type'");
    if ($typeCheck->num_rows > 0) {
        $typeCol = $typeCheck->fetch_assoc();
        if (strpos($typeCol['Type'], 'buyer') === false) {
            echo "<div class='info'>Updating Type column to include 'buyer' and 'seller'...</div>";
            $alter = "ALTER TABLE User MODIFY Type ENUM('buyer', 'seller', 'guest', 'admin', 'user') DEFAULT 'buyer'";
            if ($conn->query($alter)) {
                echo "<div class='success'>✓ Type column updated successfully!</div>";
            } else {
                echo "<div class='error'>❌ Error updating Type column: " . $conn->error . "</div>";
            }
        } else {
            echo "<div class='success'>✓ Type column already includes 'buyer' and 'seller'</div>";
        }
    }
} else {
    echo "<div class='info'>User table doesn't exist. Creating it now...</div>";
    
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    if ($conn->query($createTable) === TRUE) {
        echo "<div class='success'>✓ User table created successfully!</div>";
    } else {
        echo "<div class='error'>❌ Error creating User table: " . $conn->error . "</div>";
        echo "<pre>SQL: " . htmlspecialchars($createTable) . "</pre>";
    }
}

// Step 5: Verify table exists
echo "<h2>Step 4: Final Verification</h2>";
$finalCheck = $conn->query("SHOW TABLES LIKE 'User'");
if ($finalCheck && $finalCheck->num_rows > 0) {
    echo "<div class='success'><strong>✅ SUCCESS! User table exists and is ready to use!</strong></div>";
    echo "<p><a href='register/god/register.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Registration Page</a></p>";
} else {
    echo "<div class='error'><strong>❌ FAILED! User table still doesn't exist.</strong></div>";
    echo "<p>Please check MySQL error logs or try creating the table manually via phpMyAdmin.</p>";
}

$conn->close();
?>




