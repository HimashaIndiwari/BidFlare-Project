<?php
session_start();
include("include/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $itemTitle = mysqli_real_escape_string($connection, $_POST['item_title']);
    $itemDescription = mysqli_real_escape_string($connection, $_POST['item_description']);
    $imageUrl = mysqli_real_escape_string($connection, $_POST['image_url']);
    $category = mysqli_real_escape_string($connection, $_POST['category']);
    $duration = intval($_POST['duration']);
    $startingPrice = floatval($_POST['starting_price']);
    
    // Validate inputs
    if (empty($itemTitle) || empty($itemDescription) || empty($category) || $duration <= 0 || $startingPrice <= 0) {
        $error = "Please fill in all required fields.";
    } else {
        // Handle image upload if file is provided
        $imagePath = $imageUrl;
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['image_file']['name']);
            $targetFile = $uploadDir . $fileName;
            
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $fileType = $_FILES['image_file']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFile)) {
                    $imagePath = $targetFile;
                } else {
                    $error = "Failed to upload image file.";
                }
            } else {
                $error = "Invalid image file type. Please upload JPEG, PNG, or GIF.";
            }
        }
        
        if (empty($error)) {
            // Insert into Bid table
            // First check if Created_Date column exists, if not add it
            $checkColumn = mysqli_query($connection, "SHOW COLUMNS FROM Bid LIKE 'Created_Date'");
            if (mysqli_num_rows($checkColumn) == 0) {
                mysqli_query($connection, "ALTER TABLE Bid ADD COLUMN Created_Date DATETIME DEFAULT CURRENT_TIMESTAMP");
            }
            
            $insertQuery = "INSERT INTO Bid (Bid_name, Description, Bid_Image, Time_Duration, Starting_price, Category, User_ID, status) 
                           VALUES ('$itemTitle', '$itemDescription', '$imagePath', $duration, $startingPrice, '$category', $userId, 'active')";
            
            if (mysqli_query($connection, $insertQuery)) {
                $message = "Auction created successfully!";
                // Clear form by redirecting
                header("Location: create_auction.php?success=1");
                exit();
            } else {
                $error = "Error creating auction: " . mysqli_error($connection);
            }
        }
    }
}

// Show success message
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "Auction created successfully!";
}

$pageTitle = "Create Auction";
$additionalCSS = ["styles/create-auction.css"];
include("include/header.php");

// Default categories
$defaultCategories = ['Jewelry', 'Watches', 'Art', 'Collectibles', 'Luxury fashion', 'Antiques'];
$allCategories = $defaultCategories;
?>

<div class="create-auction-container">
    <div class="page-header">
        <h1>Create Your Auction</h1>
        <p>List your item and start receiving bids</p>
    </div>

    <?php if (!empty($message)): ?>
        <div class="success-message">
            <p>✓ <?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="error-message">
            <p>✗ <?php echo htmlspecialchars($error); ?></p>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form action="create_auction.php" method="POST" enctype="multipart/form-data" class="create-auction-form">
            <div class="form-group">
                <label for="item_title">Item Title</label>
                <input type="text" id="item_title" name="item_title" placeholder="Enter a descriptive title" required>
            </div>

            <div class="form-group">
                <label for="item_description">Item Description</label>
                <textarea id="item_description" name="item_description" rows="6" placeholder="Provide detailed information about your item..." required></textarea>
            </div>

            <div class="form-group">
                <label for="image_url">Image URL</label>
                <div class="input-with-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                    </svg>
                    <input type="url" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                </div>
                <small class="help-text">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    Enter a direct URL to an image of your item
                </small>
            </div>

            <div class="form-group">
                <label for="image_file">Or Upload Image File</label>
                <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/jpg,image/png,image/gif">
                <small class="help-text">Upload JPEG, PNG, or GIF image (max 5MB)</small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category">Category</label>
                    <div class="input-with-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                            <line x1="7" y1="7" x2="7.01" y2="7"></line>
                        </svg>
                        <select id="category" name="category" required>
                            <option value="">Select a category</option>
                            <?php foreach ($allCategories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="duration">Duration</label>
                    <div class="input-with-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <select id="duration" name="duration" required>
                            <option value="">Select duration</option>
                            <option value="24">24 hours (1 day)</option>
                            <option value="48">48 hours (2 days)</option>
                            <option value="72">72 hours (3 days)</option>
                            <option value="168">168 hours (7 days)</option>
                            <option value="336">336 hours (14 days)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="starting_price">Starting Price</label>
                <div class="input-with-icon">
                    <span class="currency-symbol">Rs</span>
                    <input type="number" id="starting_price" name="starting_price" step="0.01" min="0.01" placeholder="0.00" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="auctions.php" class="btn-cancel">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                    </svg>
                    Create Auction
                </button>
            </div>
        </form>
    </div>
</div>

<?php include("include/footer.php"); ?>

