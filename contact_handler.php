<?php
session_start();
include("include/connection.php");

// Create Contact_Submissions table if it doesn't exist
$tableCheck = mysqli_query($connection, "SHOW TABLES LIKE 'Contact_Submissions'");
if (!$tableCheck || mysqli_num_rows($tableCheck) == 0) {
    $createTable = "CREATE TABLE IF NOT EXISTS Contact_Submissions (
        Submission_ID INT PRIMARY KEY AUTO_INCREMENT,
        Full_Name VARCHAR(100) NOT NULL,
        Salutation VARCHAR(20),
        Email VARCHAR(100) NOT NULL,
        Telephone VARCHAR(20),
        Description TEXT NOT NULL,
        Submission_Date DATETIME DEFAULT CURRENT_TIMESTAMP,
        Status ENUM('new', 'read', 'replied') DEFAULT 'new'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @mysqli_query($connection, $createTable);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = mysqli_real_escape_string($connection, $_POST['full-name']);
    $salutation = mysqli_real_escape_string($connection, $_POST['salutation'] ?? '');
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $telephone = mysqli_real_escape_string($connection, $_POST['telephone'] ?? '');
    $description = mysqli_real_escape_string($connection, $_POST['description']);
    
    if (!empty($fullName) && !empty($email) && !empty($description)) {
        $insertQuery = "INSERT INTO Contact_Submissions (Full_Name, Salutation, Email, Telephone, Description) 
                       VALUES ('$fullName', '$salutation', '$email', '$telephone', '$description')";
        
        if (mysqli_query($connection, $insertQuery)) {
            header("Location: contact.php?success=1");
            exit();
        } else {
            header("Location: contact.php?error=1");
            exit();
        }
    } else {
        header("Location: contact.php?error=1");
        exit();
    }
} else {
    header("Location: contact.php");
    exit();
}
?>



