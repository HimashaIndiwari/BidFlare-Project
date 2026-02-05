<?php
session_start();
include("include/connection.php");

$pageTitle = "Browse Auctions";
$additionalCSS = ["styles/product.css", "styles/auctions.css"];

// Ensure Bid table exists to avoid runtime errors
$tableCheck = mysqli_query($connection, "SHOW TABLES LIKE 'Bid'");
if (!$tableCheck || mysqli_num_rows($tableCheck) == 0) {
    $createBidTable = "CREATE TABLE IF NOT EXISTS Bid (
        Bid_ID INT PRIMARY KEY AUTO_INCREMENT,
        Bid_name VARCHAR(100) NOT NULL,
        Description TEXT NOT NULL,
        Bid_Image VARCHAR(255),
        Time_Duration INT NOT NULL DEFAULT 48,
        Starting_price DECIMAL(10,2) NOT NULL DEFAULT 0,
        Category VARCHAR(50) NOT NULL,
        User_ID INT,
        Product_ID INT,
        status ENUM('active','expired') DEFAULT 'active',
        Created_Date DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @mysqli_query($connection, $createBidTable);
}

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

// Get search and category filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($connection, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($connection, $_GET['category']) : '';

// Build query with filters
$whereConditions = ["b.status = 'active'"];
if (!empty($search)) {
    $whereConditions[] = "(b.Bid_name LIKE '%$search%' OR b.Description LIKE '%$search%')";
}
if (!empty($category)) {
    $whereConditions[] = "b.Category = '$category'";
}

$whereClause = implode(' AND ', $whereConditions);

// Check if Payment table exists before joining
$paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
$hasPaymentTable = $paymentTableExists && mysqli_num_rows($paymentTableExists) > 0;

// Fetch active auctions/bids with current highest bid
if ($hasPaymentTable) {
    $queryBid = "SELECT b.*, u.User_name, u.Full_Name,
                 COALESCE(MAX(p.Amount), b.Starting_price) as Current_Bid,
                 COUNT(p.Payment_ID) as Bid_Count
                 FROM Bid b 
                 LEFT JOIN User u ON b.User_ID = u.User_ID 
                 LEFT JOIN Payment p ON b.Bid_ID = p.Bid_ID
                 WHERE $whereClause
                 GROUP BY b.Bid_ID
                 ORDER BY b.Bid_ID DESC";
} else {
    $queryBid = "SELECT b.*, u.User_name, u.Full_Name,
                 b.Starting_price as Current_Bid,
                 0 as Bid_Count
                 FROM Bid b 
                 LEFT JOIN User u ON b.User_ID = u.User_ID 
                 WHERE $whereClause
                 ORDER BY b.Bid_ID DESC";
}
$resultBid = mysqli_query($connection, $queryBid);

// Get all unique categories for filter dropdown
$categoriesQuery = "SELECT DISTINCT Category FROM Bid WHERE status = 'active' ORDER BY Category";
$categoriesResult = mysqli_query($connection, $categoriesQuery);
$categories = [];
while ($cat = mysqli_fetch_assoc($categoriesResult)) {
    $categories[] = $cat['Category'];
}

include("include/header.php");
?>

<!-- Updated & improved styling -->
<style>
    body {
        background-color: #9C2007 !important;
    }

    .auctions-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px 40px;
    }

    .auctions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 24px;
        justify-content: center;
        padding: 20px 0;
    }

    .auction-card {
        width: 100%;
        background: #1a1a1a;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
        transition: all 0.25s ease;
    }

    .auction-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.55);
    }

    .auction-image {
        position: relative;
        height: 380px;
        overflow: hidden;
        cursor: pointer;
    }

    .auction-image a {
        display: block;
        width: 100%;
        height: 100%;
    }

    .auction-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.4s ease;
    }

    .auction-image:hover img {
        transform: scale(1.08);
    }

    .auction-content {
        padding: 20px;
    }

    .current-bid-display .bid-amount {
        font-size: 1.7rem;
        font-weight: bold;
        color: #ffd700;
    }

    .time-left .time-value {
        font-weight: 600;
        color: #ff9500;
    }

    .category-tag {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }
</style>

<div class="auctions-container">
    <div class="page-header">
        <h1>Browse Auctions</h1>
        <p>Discover unique items and place your bids</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
        <form method="GET" action="auctions.php" class="search-filter-form">
            <div class="search-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <input type="text" name="search" placeholder="What are you looking for?" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="category-filter">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                    <line x1="7" y1="7" x2="7.01" y2="7"></line>
                </svg>
                <select name="category" id="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($category == $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="filter-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                Filter Results
            </button>
        </form>
    </div>

    <?php if (mysqli_num_rows($resultBid) > 0): ?>
        <div class="auctions-grid">
            <?php while ($bid = mysqli_fetch_assoc($resultBid)): 
                $bidId = $bid['Bid_ID'];
                $currentBid = isset($bid['Current_Bid']) ? $bid['Current_Bid'] : $bid['Starting_price'];
                
                // Calculate time remaining
                $timeRemaining = '';
                if (isset($bid['Created_Date']) && !empty($bid['Created_Date'])) {
                    $createdDate = new DateTime($bid['Created_Date']);
                    $endDate = clone $createdDate;
                    $endDate->modify('+' . $bid['Time_Duration'] . ' hours');
                    $now = new DateTime();
                    if ($now < $endDate) {
                        $diff = $now->diff($endDate);
                        $timeRemaining = $diff->format('%ad %hh %im %ss');
                    } else {
                        $timeRemaining = 'Ended';
                    }
                } else {
                    $timeRemaining = $bid['Time_Duration'] . ' hours';
                }
            ?>
                <div class="auction-card">
                    <div class="auction-image">
                        <?php if (!empty($bid['Bid_Image'])): ?>
                            <a href="<?php echo htmlspecialchars($bid['Bid_Image']); ?>" 
                               target="_blank" 
                               title="Click to view full size image">
                                <img src="<?php echo htmlspecialchars($bid['Bid_Image']); ?>" 
                                     alt="<?php echo htmlspecialchars($bid['Bid_name']); ?>">
                            </a>
                        <?php else: ?>
                            <div class="no-image">No Image</div>
                        <?php endif; ?>
                        <div class="category-tag"><?php echo htmlspecialchars($bid['Category']); ?></div>
                    </div>
                    <div class="auction-content">
                        <h3><?php echo htmlspecialchars($bid['Bid_name']); ?></h3>
                        <p class="auction-description"><?php echo htmlspecialchars($bid['Description']); ?></p>
                        <div class="auction-price-info">
                            <div class="current-bid-display">
                                <span class="bid-label">Current Bid</span>
                                <span class="bid-amount">$<?php echo number_format($currentBid, 2); ?></span>
                            </div>
                            <div class="time-left">
                                <span class="time-label">Time Left</span>
                                <span class="time-value"><?php echo $timeRemaining; ?></span>
                            </div>
                        </div>
                        <div class="auction-actions">
                            <a href="auction-detail.php?id=<?php echo $bidId; ?>" class="btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="no-auctions">
            <h2>No Active Auctions</h2>
            <p>Check back soon for new auction listings!</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="product.php" class="btn-primary">Browse Products</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include("include/footer.php"); ?>