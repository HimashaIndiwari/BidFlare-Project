<?php
session_start();
$pageTitle = "About Us";
$additionalCSS = ["styles/about.css", "styles/bg-style.css"];
include("include/header.php");
?>

    <div class="hero-section">
        <div class="hero-content">
            <h1>About Us</h1>
            <p>Welcome to BidBid, your trusted online auction platform. We provide a seamless and engaging auction experience, connecting buyers and sellers in a secure environment. Our mission is to make the process of buying and selling items through online auctions accessible and transparent for everyone. Whether you're looking to bid on unique items or auction your own, BidBid is here to make it simple and exciting.</p>
            <button class="hero-btn">Learn more</button>
        </div>
    </div>

    <div class="hero-map">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2990.274257380938!2d-70.56068388481569!3d41.45496659976631!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89e52963ac45bbcb%3A0xf05e8d125e82af10!2sDos%20Mas!5e0!3m2!1sen!2sus!4v1671220374408!5m2!1sen!2sus"
            width="600" height="350" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade" class="map"></iframe>
    </div>

    <hr>
    <div class="small-para">
        <p>BidBid offers a wide range of categories for auctions, including electronics, antiques, collectibles, and more. Our user-friendly platform allows sellers to easily list their products and buyers to discover the best deals through competitive bidding. We are committed to providing a secure and fair auction environment, backed by advanced technology and excellent customer support.</p>
    </div>
    <hr>

    <div class="team-bg">
        <div class="team1"></div>
        <div class="team2"></div>
        <div class="team3"></div>
        <div class="team4"></div>
        <div class="team5"></div>
    </div>

    <div class="team-section">
        <h1>Our Team</h1>
        <p>Meet the dedicated team behind BidBid. Our talented and passionate individuals work together to ensure that our online auction system is efficient, secure, and user-friendly. We are committed to providing the best possible experience for all our users.</p>
        <div class="team">
            <div class="team-member">
            
                <h2>Mithun</h2>
                <p>CEO</p>
            </div>
            <div class="team-member">
                
                <h2>Biyuni</h2>
                <p>Lead Designer</p>
            </div>
            <div class="team-member">
                
                <h2>Kaveen</h2>
                <p>Senior Developer</p>
            </div>
            <div class="team-member">
                
                <h2>Himasha</h2>
                <p>Product Manager</p>
            </div>
            <div class="team-member">
                
                <h2>Thrishan</h2>
                <p>Customer Support Lead</p>
            </div>
        </div>
    </div>

<?php include("include/footer.php"); ?>