<?php
session_start();
$pageTitle = "Home";
$additionalCSS = ["styles/index.css"];
include("include/header.php");
?>

    <!-- Hero Section -->
    <section class="hero-wrapper">
        <div class="hero-content">
            <h1>Discover Luxury Auctions at BidFlare</h1>
            <p>Experience the finest collection of jewelry, watches, art, and collectibles. Join exclusive auctions and bid on premium items from around the world.</p>
            <a href="auctions.php" class="cta-button">Browse Auctions</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="create_auction.php" class="cta-button" style="margin-left: 15px;">Create Auction</a>
            <?php else: ?>
                <a href="register/god/register.php" class="cta-button" style="margin-left: 15px;">Join Now</a>
            <?php endif; ?>
        </div>
        <div class="hero-image">
            <img src="./images/home/hero-1-removebg.png" alt="Luxury Auction Platform">
        </div>
    </section>

    <!-- Features Section -->
    <section class="feature-section" id="features">
        <h2>Why Choose BidFlare?</h2>
        <div class="cards">
            <div class="card">
                <img src="./images/home/hero-wrapper/accelerate-svgrepo-com.svg" alt="Fast & Secure">
                <h3>Fast & Secure</h3>
                <p>Experience lightning-fast bidding with bank-level security. Your transactions are protected with advanced encryption technology.</p>
            </div>
            <div class="card">
                <img src="./images/home/hero-wrapper/computer-svgrepo-com.svg" alt="Premium Collection">
                <h3>Premium Collection</h3>
                <p>Browse exclusive luxury items including fine jewelry, vintage watches, rare art pieces, and collectible antiques.</p>
            </div>
            <div class="card">
                <img src="./images/home/hero-wrapper/conversation-svgrepo-com.svg" alt="Expert Support">
                <h3>Expert Support</h3>
                <p>Our dedicated team provides 24/7 customer support to ensure your auction experience is seamless and enjoyable.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <h2>What Our Customers Say</h2>
        <div class="cards">
            <div class="card">
                <img src="./images/home/textermonial/artist-avatar-marilyn-svgrepo-com.svg" alt="Customer 1">
                <h3>Amenda</h3>
                <p>"BidFlare has transformed how I collect luxury items. The platform is elegant and the auctions are truly premium!"</p>
            </div>
            <div class="card">
                <img src="./images/home/textermonial/avatar-muslim-paranja-svgrepo-com.svg" alt="Customer 2">
                <h3>Sinoli</h3>
                <p>"I've won several amazing pieces through BidFlare. The bidding process is smooth and the items are authentic."</p>
            </div>
            <div class="card">
                <img src="./images/home/textermonial/beard-hipster-male-svgrepo-com.svg" alt="Customer 3">
                <h3>Susanta</h3>
                <p>"The best auction platform for luxury collectors. Professional service and incredible selection of rare items."</p>
            </div>
        </div>
    </section>

<?php 
$additionalJS = ["js/index.js"];
include("include/footer.php"); 
?>
