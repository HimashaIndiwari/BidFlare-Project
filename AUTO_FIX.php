<?php
/**
 * AUTO FIX - This will definitely fix your database!
 * Just open: http://localhost/MLB_03.02_07/AUTO_FIX.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "auc";

?>
<!DOCTYPE html>
<html>
<head>
    <title>Auto Fix Database</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 { color: #333; margin-bottom: 20px; }
        .step { 
            background: #f8f9fa; 
            padding: 15px; 
            margin: 10px 0; 
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 10px 0;
            border-left: 4px solid #28a745;
        }
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 10px 0;
            border-left: 4px solid #dc3545;
        }
        .info { 
            background: #d1ecf1; 
            color: #0c5460; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 10px 0;
            border-left: 4px solid #17a2b8;
        }
        .btn { 
            background: #667eea; 
            color: white; 
            padding: 12px 24px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block; 
            margin: 10px 5px 0 0;
            font-weight: bold;
        }
        .btn:hover { background: #5568d3; }
        pre { 
            background: #2d2d2d; 
            color: #f8f8f2; 
            padding: 15px; 
            border-radius: 5px; 
            overflow-x: auto;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Auto Fix Database</h1>
        <p>This script will automatically fix your database issues.</p>
        <hr style="margin: 20px 0;">
        
        <?php
        $allGood = true;
        
        // Step 1: Connect to MySQL
        echo "<div class='step'><strong>Step 1:</strong> Connecting to MySQL...</div>";
        $conn = @new mysqli($servername, $username, $password);
        
        if ($conn->connect_error) {
            echo "<div class='error'><strong>❌ FAILED:</strong> Cannot connect to MySQL. Error: " . $conn->connect_error . "</div>";
            echo "<p><strong>Solution:</strong> Make sure MySQL is running in XAMPP Control Panel.</p>";
            $allGood = false;
        } else {
            echo "<div class='success'>✓ Connected to MySQL successfully!</div>";
        }
        
        if ($allGood) {
            // Step 2: Create Database
            echo "<div class='step'><strong>Step 2:</strong> Creating database '$dbname'...</div>";
            $sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
            if ($conn->query($sql)) {
                echo "<div class='success'>✓ Database '$dbname' is ready!</div>";
            } else {
                echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
                $allGood = false;
            }
        }
        
        if ($allGood) {
            // Step 3: Select Database
            $conn->select_db($dbname);
            echo "<div class='success'>✓ Selected database '$dbname'</div>";
            
            // Step 4: Check/Create User Table
            echo "<div class='step'><strong>Step 3:</strong> Checking User table...</div>";
            $tableCheck = $conn->query("SHOW TABLES LIKE 'User'");
            
            if ($tableCheck && $tableCheck->num_rows > 0) {
                echo "<div class='info'>ℹ User table exists. Checking structure...</div>";
                
                // Check Type column
                $typeCheck = $conn->query("SHOW COLUMNS FROM User WHERE Field = 'Type'");
                if ($typeCheck && $typeCheck->num_rows > 0) {
                    $typeCol = $typeCheck->fetch_assoc();
                    if (strpos($typeCol['Type'], 'buyer') === false) {
                        echo "<div class='info'>Updating Type column...</div>";
                        $alter = "ALTER TABLE User MODIFY Type ENUM('buyer', 'seller', 'guest', 'admin', 'user') DEFAULT 'buyer'";
                        if ($conn->query($alter)) {
                            echo "<div class='success'>✓ Type column updated!</div>";
                        } else {
                            echo "<div class='error'>⚠ Could not update Type column: " . $conn->error . "</div>";
                        }
                    } else {
                        echo "<div class='success'>✓ Type column is correct!</div>";
                    }
                }
            } else {
                echo "<div class='info'>Creating User table...</div>";
                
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
                
                if ($conn->query($createTable)) {
                    echo "<div class='success'>✓ User table created successfully!</div>";
                } else {
                    echo "<div class='error'>❌ Error creating table: " . $conn->error . "</div>";
                    echo "<pre>" . htmlspecialchars($createTable) . "</pre>";
                    $allGood = false;
                }
            }
            
            // Final Check
            echo "<div class='step'><strong>Step 4:</strong> Final verification...</div>";
            $finalCheck = $conn->query("SHOW TABLES LIKE 'User'");
            if ($finalCheck && $finalCheck->num_rows > 0) {
                echo "<div class='success' style='font-size: 18px; padding: 20px;'><strong>✅ SUCCESS! Everything is fixed!</strong></div>";
                echo "<p style='margin-top: 20px;'><a href='register/god/register.php' class='btn'>Go to Registration Page →</a></p>";
            } else {
                echo "<div class='error'><strong>❌ Something went wrong. Table still doesn't exist.</strong></div>";
            }
        }
        
        if ($allGood && isset($conn)) {
            $conn->close();
        }
        ?>
        
        <hr style="margin: 30px 0;">
        <h3>Need More Help?</h3>
        <ul>
            <li>Make sure <strong>Apache</strong> and <strong>MySQL</strong> are running in XAMPP Control Panel</li>
            <li>Check phpMyAdmin: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>
            <li>Verify database exists: Look for <code>auc</code> in the left sidebar</li>
        </ul>
    </div>
</body>
</html>




