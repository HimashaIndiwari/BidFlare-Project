<?php
session_start();
$pageTitle = "How It Works";
$additionalCSS = ["styles/how-it-works.css"];
include("include/header.php");
?>

<div class="how-it-works-container">
    <div class="page-header">
        <h1>How BidBid Works</h1>
        <p>Get started with our easy-to-use auction platform in just a few simple steps</p>
    </div>

    <div class="steps-section">
        <div class="step-card">
            <div class="step-number">1</div>
            <div class="step-icon">👤</div>
            <h3>Create Your Account</h3>
            <p>Sign up for free and create your BidBid account. Choose to register as a Buyer or Seller based on your needs.</p>
        </div>

        <div class="step-card">
            <div class="step-number">2</div>
            <div class="step-icon">🔍</div>
            <h3>Browse Auctions</h3>
            <p>Explore our wide range of active auctions. Filter by category, price range, or time remaining to find items you love.</p>
        </div>

        <div class="step-card">
            <div class="step-number">3</div>
            <div class="step-icon">💰</div>
            <h3>Place Your Bid</h3>
            <p>Found something you want? Place your bid! Our system automatically tracks the highest bidder in real-time.</p>
        </div>

        <div class="step-card">
            <div class="step-number">4</div>
            <div class="step-icon">⏰</div>
            <h3>Wait for Results</h3>
            <p>Monitor your bids as the auction progresses. You'll be notified if you're outbid or when the auction ends.</p>
        </div>

        <div class="step-card">
            <div class="step-number">5</div>
            <div class="step-icon">🏆</div>
            <h3>Win & Complete</h3>
            <p>If you win, complete your purchase securely. Sellers receive payment, and you get your item delivered safely.</p>
        </div>

        <div class="step-card">
            <div class="step-number">6</div>
            <div class="step-icon">⭐</div>
            <h3>Rate & Review</h3>
            <p>Share your experience! Rate sellers and leave reviews to help build our trusted community.</p>
        </div>
    </div>

    <div class="info-sections">
        <div class="info-card">
            <h2>For Buyers</h2>
            <ul>
                <li>✓ Browse thousands of items up for auction</li>
                <li>✓ Place bids on items you want</li>
                <li>✓ Get notified when you win or are outbid</li>
                <li>✓ Secure payment processing</li>
                <li>✓ Track your bidding history</li>
            </ul>
            <a href="register/god/register.php" class="cta-button">Start Bidding</a>
        </div>

        <div class="info-card">
            <h2>For Sellers</h2>
            <ul>
                <li>✓ List your products easily</li>
                <li>✓ Set starting prices and auction duration</li>
                <li>✓ Reach thousands of potential buyers</li>
                <li>✓ Manage your listings from your dashboard</li>
                <li>✓ Get paid securely when items sell</li>
            </ul>
            <a href="register/god/register.php" class="cta-button">Start Selling</a>
        </div>
    </div>

    <div class="faq-preview">
        <h2>Have Questions?</h2>
        <p>Check out our FAQ section for answers to common questions about bidding, selling, payments, and more.</p>
        <a href="faq.php" class="cta-button">View FAQ</a>
    </div>
</div>

<?php include("include/footer.php"); ?>




