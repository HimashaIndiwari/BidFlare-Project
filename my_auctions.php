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

// Fetch user's auctions
$paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
if ($paymentTableExists && mysqli_num_rows($paymentTableExists) > 0) {
    $query = "SELECT b.*, 
              COALESCE(MAX(p.Amount), b.Starting_price) as Current_Price,
              COUNT(p.Payment_ID) as Bid_Count
              FROM Bid b
              LEFT JOIN Payment p ON b.Bid_ID = p.Bid_ID
              WHERE b.User_ID = $userId
              GROUP BY b.Bid_ID
              ORDER BY b.Bid_ID DESC";
} else {
    $query = "SELECT b.*, 
              b.Starting_price as Current_Price,
              0 as Bid_Count
              FROM Bid b
              WHERE b.User_ID = $userId
              ORDER BY b.Bid_ID DESC";
}
$result = mysqli_query($connection, $query);

// Calculate statistics
$totalAuctions = 0;
$activeAuctions = 0;
$endedAuctions = 0;
$auctions = [];

while ($row = mysqli_fetch_assoc($result)) {
    $auctions[] = $row;
    $totalAuctions++;
    if ($row['status'] == 'active') {
        $activeAuctions++;
    } else {
        $endedAuctions++;
    }
}

$pageTitle = "My Auctions";
$additionalCSS = ["styles/my-auctions.css"];
include("include/header.php");
?>

<div class="my-auctions-container">
    <div class="page-header">
        <div class="header-content">
            <div>
                <h1>My Auctions</h1>
                <p>Manage your listed auctions</p>
            </div>
            <a href="create_auction.php" class="btn-create">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Create New Auction
            </a>
        </div>
    </div>

    <?php if (count($auctions) > 0): ?>
        <div class="auctions-table-container">
            <table class="auctions-table">
                <thead>
                    <tr>
                        <th>ITEM</th>
                        <th>CURRENT PRICE</th>
                        <th>BIDS</th>
                        <th>STATUS</th>
                        <th>END DATE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($auctions as $auction): 
                        $currentPrice = isset($auction['Current_Price']) ? $auction['Current_Price'] : $auction['Starting_price'];
                        $bidCount = isset($auction['Bid_Count']) ? $auction['Bid_Count'] : 0;
                        
                        // Calculate end date
                        $endDate = '';
                        $timeRemaining = '';
                        if (isset($auction['Created_Date']) && !empty($auction['Created_Date'])) {
                            $createdDate = new DateTime($auction['Created_Date']);
                            $endDateTime = clone $createdDate;
                            $endDateTime->modify('+' . $auction['Time_Duration'] . ' hours');
                            $endDate = $endDateTime->format('M d, Y H:i');
                            
                            $now = new DateTime();
                            if ($now < $endDateTime) {
                                $diff = $now->diff($endDateTime);
                                $timeRemaining = $diff->format('%ad %hh %im %ss');
                            } else {
                                $timeRemaining = 'Ended';
                            }
                        } else {
                            $endDate = 'N/A';
                            $timeRemaining = $auction['Time_Duration'] . ' hours';
                        }
                    ?>
                        <tr>
                            <td class="item-cell">
                                <div class="item-info">
                                    <?php if (!empty($auction['Bid_Image'])): ?>
                                        <img src="<?php echo htmlspecialchars($auction['Bid_Image']); ?>" alt="<?php echo htmlspecialchars($auction['Bid_name']); ?>" class="item-image">
                                    <?php else: ?>
                                        <div class="item-image-placeholder">No Image</div>
                                    <?php endif; ?>
                                    <div class="item-details">
                                        <h3><?php echo htmlspecialchars($auction['Bid_name']); ?></h3>
                                        <p><?php echo htmlspecialchars(substr($auction['Description'], 0, 50)) . '...'; ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="price-cell">$<?php echo number_format($currentPrice, 2); ?></td>
                            <td class="bids-cell"><?php echo $bidCount; ?></td>
                            <td>
                                <span class="status-badge <?php echo $auction['status']; ?>">
                                    <?php echo ucfirst($auction['status']); ?>
                                </span>
                            </td>
                            <td class="time-cell"><?php echo $timeRemaining; ?></td>
                            <td>
                                <a href="auction-detail.php?id=<?php echo $auction['Bid_ID']; ?>" class="btn-view">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="no-auctions">
            <h2>You haven't created any auctions yet</h2>
            <p>Start by creating your first auction!</p>
            <a href="create_auction.php" class="btn-create">Create New Auction</a>
        </div>
    <?php endif; ?>

    <!-- Summary Statistics -->
    <div class="statistics-section">
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Total Auctions</h3>
                <p class="stat-value"><?php echo $totalAuctions; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon active">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Active Auctions</h3>
                <p class="stat-value"><?php echo $activeAuctions; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon ended">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </div>
            <div class="stat-content">
                <h3>Ended Auctions</h3>
                <p class="stat-value"><?php echo $endedAuctions; ?></p>
            </div>
        </div>
    </div>
</div>

<?php include("include/footer.php"); ?>

