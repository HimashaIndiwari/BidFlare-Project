<?php

include_once 'include/connection.php';
include_once 'include/login_function.php';

$errormsg = ""; // Initialize the error message variable
$email_value = ""; // Initialize email field value
$password_value = ""; // Initialize password field value

// Check for registration success message
$registered = isset($_GET['registered']) ? $_GET['registered'] : '';
$success_msg = "";

if ($registered == '1') {
    $success_msg = "Registration successful! Please login with your credentials.";
}

// Check for login failed parameter (for backward compatibility)
if (isset($_GET['login']) && $_GET['login'] == 'failed') {
    $errormsg = "Invalid email or password. Please try again.";
}

if (isset($_POST['email']) && isset($_POST['password'])) {
    $webmail = trim($_POST['email']);
    $pass = $_POST['password'];
    
    // Store values for re-display if error occurs
    $email_value = htmlspecialchars($webmail);
    $password_value = ""; // Don't preserve password for security

    // Validate inputs
    if (empty($webmail) || empty($pass)) {
        $errormsg = "Please enter both email and password.";
    } else {
        // Use login function
        $errormsg = login($webmail, $pass, $connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/login.css">
    <title>Login Page</title>
</head>
<body>
    <div class="login_area">
        <h1 class="title">Login...!!</h1>
        <form action="login.php" method="post">
            <fieldset>
                <div class="errors">
                <?php
                    if (!empty($success_msg)) {
                        echo '<div class="success-message">' . htmlspecialchars($success_msg) . '</div>';
                    }
                    if (!empty($errormsg)) { // Check if error message is not empty
                        echo '<div class="error-message">' . htmlspecialchars($errormsg) . '</div>'; // Display specific error message
                    }
                ?>
                </div>
                <table>
                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td><input type="email" name="email" id="email" value="<?php echo $email_value; ?>" placeholder="Enter your email" required autocomplete="email"></td>
                    </tr>
                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td><input type="password" name="password" id="password" value="<?php echo $password_value; ?>" placeholder="Enter your password" required autocomplete="current-password"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><input type="submit" value="Login" id="btn"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><a href="register/god/register.php">Register</a></td>
                    </tr>
                </table>
            </fieldset>
        </form>
    </div>
</body>
</html>
