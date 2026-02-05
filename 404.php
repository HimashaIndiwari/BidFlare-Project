<?php
http_response_code(404);
$pageTitle = "404 - Page Not Found";
$additionalCSS = ["styles/error.css"];
include("include/header.php");
?>

<div class="error-container">
    <div class="error-content">
        <div class="error-code">404</div>
        <h1>Page Not Found</h1>
        <p>The page you're looking for doesn't exist or has been moved.</p>
        <div class="error-actions">
            <a href="index.php" class="btn-primary">Go to Homepage</a>
            <a href="javascript:history.back()" class="btn-secondary">Go Back</a>
        </div>
    </div>
</div>

<?php include("include/footer.php"); ?>




