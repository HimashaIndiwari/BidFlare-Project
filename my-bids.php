<?php
session_start();
include("include/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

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

// Fetch user's bids
$paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
if ($paymentTableExists && mysqli_num_rows($paymentTableExists) > 0) {
    $query = "SELECT p.*, b.Bid_name, b.Description, b.Bid_Image, b.Category, b.Time_Duration, b.status as auction_status, b.Starting_price
              FROM Payment p
              JOIN Bid b ON p.Bid_ID = b.Bid_ID
              WHERE p.User_ID = $userId
              ORDER BY p.Payment_ID DESC";
} else {
    // Return empty result if Payment table doesn't exist
    $query = "SELECT NULL as Payment_ID, NULL as Amount, NULL as Bid_ID, b.Bid_name, b.Description, b.Bid_Image, b.Category, b.Time_Duration, b.status as auction_status, b.Starting_price
              FROM Bid b
              WHERE 1=0";
}
$result = mysqli_query($connection, $query);

$pageTitle = "My Bids";
$additionalCSS = ["styles/my-bids.css"];
include("include/header.php");
?>

<div class="my-bids-container">
    <div class="page-header">
        <h1>My Bids</h1>
        <p>Track all your active and past bids</p>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="bids-list">
            <?php 
            $currentBidId = 0;
            $userBids = [];
            
            // Group bids by auction
            while ($row = mysqli_fetch_assoc($result)) {
                $bidId = $row['Bid_ID'];
                if (!isset($userBids[$bidId])) {
                    $userBids[$bidId] = [
                        'auction' => $row,
                        'bids' => []
                    ];
                }
                $userBids[$bidId]['bids'][] = $row;
            }
            
            foreach ($userBids as $bidId => $data):
                $auction = $data['auction'];
                $bids = $data['bids'];
                $highestBid = max(array_column($bids, 'Amount'));
                
                // Get current highest bid for this auction
                $currentHighest = $highestBid;
                $paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
                if ($paymentTableExists && mysqli_num_rows($paymentTableExists) > 0) {
                    $currentHighestQuery = "SELECT MAX(Amount) as max_bid FROM Payment WHERE Bid_ID = $bidId";
                    $currentHighestResult = mysqli_query($connection, $currentHighestQuery);
                    if ($currentHighestResult && $row = mysqli_fetch_assoc($currentHighestResult)) {
                        $currentHighest = $row['max_bid'] ? $row['max_bid'] : (isset($auction['Starting_price']) ? $auction['Starting_price'] : 0);
                    }
                } else {
                    $currentHighest = isset($auction['Starting_price']) ? $auction['Starting_price'] : 0;
                }
                
                $isWinning = ($highestBid == $currentHighest);
            ?>
                <div class="bid-item">
                    <div class="bid-image">
                        <?php if (!empty($auction['Bid_Image'])): ?>
                            <img src="<?php echo htmlspecialchars($auction['Bid_Image']); ?>" alt="<?php echo htmlspecialchars($auction['Bid_name']); ?>">
                        <?php else: ?>
                            <div class="no-image">No Image</div>
                        <?php endif; ?>
                        <?php if ($isWinning && $auction['auction_status'] == 'active'): ?>
                            <span class="winning-badge">Winning</span>
                        <?php endif; ?>
                    </div>
                    <div class="bid-details">
                        <h3><a href="auction-detail.php?id=<?php echo $bidId; ?>"><?php echo htmlspecialchars($auction['Bid_name']); ?></a></h3>
                        <p class="bid-description"><?php echo htmlspecialchars($auction['Description']); ?></p>
                        <div class="bid-info">
                            <div class="info-row">
                                <span class="label">Category:</span>
                                <span class="value"><?php echo htmlspecialchars($auction['Category']); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="label">Your Highest Bid:</span>
                                <span class="value price">Rs. <?php echo number_format($highestBid, 2); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="label">Current Highest Bid:</span>
                                <span class="value price">Rs. <?php echo number_format($currentHighest, 2); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="label">Status:</span>
                                <span class="value status <?php echo $auction['auction_status']; ?>">
                                    <?php echo ucfirst($auction['auction_status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="bid-actions">
                            <a href="auction-detail.php?id=<?php echo $bidId; ?>" class="btn-view">View Auction</a>
                            <?php if (!$isWinning && $auction['auction_status'] == 'active'): ?>
                                <a href="auction-detail.php?id=<?php echo $bidId; ?>" class="btn-bid-again">Bid Again</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-bids">
            <h2>You haven't placed any bids yet</h2>
            <p>Start bidding on amazing items!</p>
            <a href="auctions.php" class="cta-button">Browse Auctions</a>
        </div>
    <?php endif; ?>
</div>

<?php include("include/footer.php"); ?>


