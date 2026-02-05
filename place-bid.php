<?php
session_start();
include("include/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bid_id']) && isset($_POST['bid_amount'])) {
    $bidId = intval($_POST['bid_id']);
    $bidAmount = floatval($_POST['bid_amount']);
    $userId = $_SESSION['user_id'];
    
    // Validate bid amount
    $auctionQuery = "SELECT Starting_price FROM Bid WHERE Bid_ID = $bidId AND status = 'active'";
    $auctionResult = mysqli_query($connection, $auctionQuery);
    
    if ($auctionResult && $auction = mysqli_fetch_assoc($auctionResult)) {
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
        
        // Get current highest bid
        $currentBid = $auction['Starting_price'];
        $paymentTableExists = mysqli_query($connection, "SHOW TABLES LIKE 'Payment'");
        if ($paymentTableExists && mysqli_num_rows($paymentTableExists) > 0) {
            $currentBidQuery = "SELECT MAX(Amount) as max_bid FROM Payment WHERE Bid_ID = $bidId";
            $currentBidResult = mysqli_query($connection, $currentBidQuery);
            if ($currentBidResult && $row = mysqli_fetch_assoc($currentBidResult)) {
                $currentBid = $row['max_bid'] ? $row['max_bid'] : $auction['Starting_price'];
            }
        }
        
        if ($bidAmount > $currentBid) {
            // Check if Payment_Date column exists, if not add it
            $checkPaymentDate = mysqli_query($connection, "SHOW COLUMNS FROM Payment LIKE 'Payment_Date'");
            if (mysqli_num_rows($checkPaymentDate) == 0) {
                mysqli_query($connection, "ALTER TABLE Payment ADD COLUMN Payment_Date DATETIME DEFAULT CURRENT_TIMESTAMP");
            }
            
            // Insert bid
            $insertQuery = "INSERT INTO Payment (Amount, User_ID, Bid_ID, Payment_Date) 
                           VALUES ($bidAmount, $userId, $bidId, NOW())";
            
            if (mysqli_query($connection, $insertQuery)) {
                header("Location: auction-detail.php?id=$bidId&bid=success");
                exit();
            } else {
                header("Location: auction-detail.php?id=$bidId&error=database");
                exit();
            }
        } else {
            header("Location: auction-detail.php?id=$bidId&error=lowbid");
            exit();
        }
    } else {
        header("Location: auctions.php?error=notfound");
        exit();
    }
} else {
    header("Location: auctions.php");
    exit();
}
?>


