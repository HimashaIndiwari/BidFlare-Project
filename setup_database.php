<?php
/**
 * Database Setup Script
 * Run this file once to set up your database
 * Access via: http://localhost/MLB_03.02_07/setup_database.php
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

echo "<h2>BidBid Database Setup</h2>";
echo "<p>Setting up database...</p>";

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "<p>✓ Database '$dbname' created or already exists.</p>";
} else {
    echo "<p>✗ Error creating database: " . $conn->error . "</p>";
}

// Select the database
$conn->select_db($dbname);

// Read and execute SQL file
$sqlFile = __DIR__ . '/sql/database.sql';
if (!file_exists($sqlFile)) {
    die("<p>✗ Error: database.sql file not found at: $sqlFile</p>");
}

echo "<p>Reading SQL file...</p>";
$sql = file_get_contents($sqlFile);

// Remove CREATE DATABASE and USE statements (we already handled that)
$sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
$sql = preg_replace('/USE.*?;/i', '', $sql);

// Split by semicolon and execute each statement
$statements = array_filter(array_map('trim', explode(';', $sql)));

$successCount = 0;
$errorCount = 0;

foreach ($statements as $statement) {
    if (!empty($statement)) {
        if ($conn->query($statement) === TRUE) {
            $successCount++;
        } else {
            $errorCount++;
            // Only show errors that aren't "table already exists"
            if (strpos($conn->error, 'already exists') === false) {
                echo "<p style='color: orange;'>⚠ " . $conn->error . "</p>";
            }
        }
    }
}

echo "<hr>";
echo "<h3>Setup Complete!</h3>";
echo "<p>✓ Successfully executed: $successCount statements</p>";
if ($errorCount > 0) {
    echo "<p>⚠ Errors/Warnings: $errorCount (some may be expected if tables already exist)</p>";
}

echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Delete this file (setup_database.php) for security</li>";
echo "<li>Go to: <a href='index.php'>Home Page</a></li>";
echo "<li>Try: <a href='register/god/register.php'>Registration</a></li>";
echo "</ul>";

$conn->close();
?>

