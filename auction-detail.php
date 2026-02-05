<?php
session_start();
include("include/connection.php");

if (!isset($_GET['id'])) {
    header("Location: auctions.php");
    exit();
}

$bidId = intval($_GET['id']);

// Fetch auction details
$query = "SELECT b.*, u.User_name, u.Full_Name, u.Email as seller_email
          FROM Bid b 
          LEFT JOIN User u ON b.User_ID = u.User_ID 
          WHERE b.Bid_ID = $bidId AND b.status = 'active'";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: auctions.php?error=notfound");
    exit();
}

$auction = mysqli_fetch_assoc($result);

// Ensure Payment table exists
$paymentTableCheck = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
if (!$paymentTableCheck || mysqli_num_rows($paymentTableCheck) == 0) {
    $createPaymentTable = "CREATE TABLE IF NOT EXISTS Payment (
        Payment_ID INT PRIMARY KEY AUTO_INCREMENT,
        Amount DECIMAL(10, 2) NOT NULL,
        User_ID INT,
        Seller_ID INT,
        Bid_ID INT,
        Payment_Date DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (User_ID) REFERENCES User(User_ID) ON DELETE SET NULL,
        FOREIGN KEY (Bid_ID) REFERENCES Bid(Bid_ID) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @mysqli_query($connection, $createPaymentTable);
}

// Fetch current highest bid (if any)
$currentBid = $auction['Starting_price'];
$paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
if ($paymentTableExists && mysqli_num_rows($paymentTableExists) > 0) {
    $bidQuery = "SELECT MAX(Amount) as max_bid FROM Payment WHERE Bid_ID = $bidId";
    $bidResult = mysqli_query($connection, $bidQuery);
    if ($bidResult && $row = mysqli_fetch_assoc($bidResult)) {
        $currentBid = $row['max_bid'] ? $row['max_bid'] : $auction['Starting_price'];
    }
}

// Calculate auction end date/time
$auctionEndDate = '';
$timeRemaining = '';
if (isset($auction['Created_Date']) && !empty($auction['Created_Date'])) {
    $createdDate = new DateTime($auction['Created_Date']);
    $endDate = clone $createdDate;
    $endDate->modify('+' . $auction['Time_Duration'] . ' hours');
    $auctionEndDate = $endDate->format('M d, Y H:i');
    
    $now = new DateTime();
    if ($now < $endDate) {
        $diff = $now->diff($endDate);
        $timeRemaining = $diff->format('%ad %hh %im %ss');
    } else {
        $timeRemaining = 'Ended';
    }
} else {
    // Fallback if Created_Date doesn't exist
    $auctionEndDate = 'N/A';
    $timeRemaining = $auction['Time_Duration'] . ' hours';
}

// Fetch bid history
$bidHistory = [];
$paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
if ($paymentTableExists && mysqli_num_rows($paymentTableExists) > 0) {
    // Check if Payment_Date column exists, if not add it
    $checkPaymentDate = mysqli_query($connection, "SHOW COLUMNS FROM Payment LIKE 'Payment_Date'");
    if (mysqli_num_rows($checkPaymentDate) == 0) {
        mysqli_query($connection, "ALTER TABLE Payment ADD COLUMN Payment_Date DATETIME DEFAULT CURRENT_TIMESTAMP");
    }
    
    $bidHistoryQuery = "SELECT p.*, u.User_name, u.Full_Name 
                        FROM Payment p 
                        LEFT JOIN User u ON p.User_ID = u.User_ID 
                        WHERE p.Bid_ID = $bidId 
                        ORDER BY p.Payment_ID DESC";
    $bidHistoryResult = mysqli_query($connection, $bidHistoryQuery);
    if ($bidHistoryResult) {
        while ($bid = mysqli_fetch_assoc($bidHistoryResult)) {
            $bidHistory[] = $bid;
        }
    }
}

$pageTitle = htmlspecialchars($auction['Bid_name']);
$additionalCSS = ["styles/auction-detail.css"];
include("include/header.php");
?>

<div class="auction-detail-container">
    <!-- Breadcrumb Navigation -->
    <nav class="breadcrumb">
        <a href="index.php">Home</a>
        <span class="separator">></span>
        <a href="auctions.php">Browse Auctions</a>
        <span class="separator">></span>
        <a href="auctions.php?category=<?php echo urlencode($auction['Category']); ?>"><?php echo htmlspecialchars($auction['Category']); ?></a>
        <span class="separator">></span>
        <span class="current"><?php echo htmlspecialchars($auction['Bid_name']); ?></span>
    </nav>
    <div class="auction-main">
        <div class="auction-images">
            <?php if (!empty($auction['Bid_Image'])): ?>
                <img src="<?php echo htmlspecialchars($auction['Bid_Image']); ?>" alt="<?php echo htmlspecialchars($auction['Bid_name']); ?>" class="main-image">
            <?php else: ?>
                <div class="no-image-large">No Image Available</div>
            <?php endif; ?>
        </div>

        <div class="auction-info">
            <div class="auction-header">
                <h1><?php echo htmlspecialchars($auction['Bid_name']); ?></h1>
                <span class="category-badge"><?php echo htmlspecialchars($auction['Category']); ?></span>
            </div>

            <div class="auction-meta">
                <?php if (!empty($auction['User_name'])): ?>
                <div class="meta-item">
                    <span class="label">Seller:</span>
                    <span class="value"><?php echo htmlspecialchars($auction['User_name']); ?></span>
                </div>
                <?php endif; ?>
                <?php if (isset($auction['Created_Date']) && !empty($auction['Created_Date'])): 
                    $createdDate = new DateTime($auction['Created_Date']);
                ?>
                <div class="meta-item">
                    <span class="label">Posted:</span>
                    <span class="value"><?php echo $createdDate->format('M d, Y'); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div class="price-section">
                <div class="starting-price">
                    <span class="label">Starting Price:</span>
                    <span class="price">$<?php echo number_format($auction['Starting_price'], 2); ?></span>
                </div>
                <div class="current-bid">
                    <span class="label">Current Bid:</span>
                    <span class="price highlight">$<?php echo number_format($currentBid, 2); ?></span>
                </div>
                <div class="auction-ends">
                    <span class="label">Auction Ends:</span>
                    <span class="value"><?php echo $auctionEndDate; ?></span>
                </div>
                <div class="time-remaining-display">
                    <span class="time-value"><?php echo $timeRemaining; ?></span>
                </div>
            </div>

            <div class="description-section">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($auction['Description'])); ?></p>
            </div>

            <?php 
            // Show messages
            if (isset($_GET['bid']) && $_GET['bid'] == 'success'): ?>
                <div class="success-message">
                    <p>✓ Your bid has been placed successfully!</p>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): 
                $errorMsg = '';
                if ($_GET['error'] == 'lowbid') {
                    $errorMsg = 'Your bid must be higher than the current highest bid.';
                } elseif ($_GET['error'] == 'database') {
                    $errorMsg = 'An error occurred. Please try again.';
                }
            ?>
                <div class="error-message">
                    <p>✗ <?php echo htmlspecialchars($errorMsg); ?></p>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="bidding-section">
                    <h3>Place Your Bid</h3>
                    <form action="place-bid.php" method="POST" class="bid-form">
                        <input type="hidden" name="bid_id" value="<?php echo $bidId; ?>">
                        <div class="bid-input-group">
                            <label for="bid_amount">Your Bid (min $<?php echo number_format($currentBid + 0.01, 2); ?>)</label>
                            <div class="bid-input-wrapper">
                                <span class="currency-symbol">$</span>
                                <input type="number" 
                                       id="bid_amount" 
                                       name="bid_amount" 
                                       min="<?php echo $currentBid + 0.01; ?>" 
                                       step="0.01" 
                                       value="<?php echo number_format($currentBid + 0.01, 2); ?>" 
                                       required>
                            </div>
                        </div>
                        <button type="submit" class="btn-bid">Place Bid</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="login-prompt">
                    <p>You need to be logged in to place a bid.</p>
                    <a href="login.php?redirect=auction-detail.php?id=<?php echo $bidId; ?>" class="btn-primary">Login to Bid</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bid History Section -->
    <div class="bid-history-section">
        <h2>Bid History</h2>
        <?php if (count($bidHistory) > 0): ?>
            <div class="bid-history-table">
                <table>
                    <thead>
                        <tr>
                            <th>BIDDER</th>
                            <th>BID AMOUNT</th>
                            <th>DATE & TIME</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bidHistory as $bid): 
                            $bidderName = !empty($bid['Full_Name']) ? htmlspecialchars($bid['Full_Name']) : htmlspecialchars($bid['User_name']);
                            $isCurrentUser = isset($_SESSION['user_id']) && $bid['User_ID'] == $_SESSION['user_id'];
                        ?>
                            <tr>
                                <td>
                                    <?php echo $bidderName; ?>
                                    <?php if ($isCurrentUser): ?>
                                        <span class="you-badge">You</span>
                                    <?php endif; ?>
                                </td>
                                <td class="bid-amount">$<?php echo number_format($bid['Amount'], 2); ?></td>
                                <td>
                                    <?php 
                                    // Try to get timestamp from Payment table
                                    if (isset($bid['Payment_Date']) && !empty($bid['Payment_Date'])) {
                                        try {
                                            $date = new DateTime($bid['Payment_Date']);
                                            echo $date->format('M d, Y H:i:s');
                                        } catch (Exception $e) {
                                            echo 'N/A';
                                        }
                                    } else {
                                        // Fallback: use current time for display
                                        echo date('M d, Y H:i:s');
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-bids-message">
                <p>No bids have been placed on this auction yet. Be the first to bid!</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="auction-actions">
        <a href="auctions.php" class="btn-secondary">← Back to Auctions</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="my-bids.php" class="btn-secondary">My Bids</a>
        <?php endif; ?>
    </div>
</div>

<?php include("include/footer.php"); ?>

