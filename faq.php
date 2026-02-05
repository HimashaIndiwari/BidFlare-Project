<?php
session_start();
$pageTitle = "Frequently Asked Questions";
$additionalCSS = ["styles/faq.css"];
include("include/header.php");
?>

<div class="faq-container">
    <div class="page-header">
        <h1>Frequently Asked Questions</h1>
        <p>Find answers to common questions about BidBid auction platform</p>
    </div>

    <div class="faq-section">
        <h2>General Questions</h2>
        <div class="faq-item">
            <div class="faq-question">
                <h3>What is BidBid?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>BidBid is an online auction platform where you can buy and sell items through competitive bidding. Whether you're looking for unique products or want to sell your items, BidBid provides a secure and user-friendly platform.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>How do I create an account?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>Creating an account is easy! Click on "Sign Up" in the navigation bar, fill in your details, choose whether you want to be a Buyer or Seller, and you're ready to start. Registration is completely free.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>Is BidBid free to use?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>Yes! Creating an account and browsing auctions is completely free. There are no hidden fees for buyers. Sellers may have minimal listing fees depending on the item category.</p>
            </div>
        </div>
    </div>

    <div class="faq-section">
        <h2>Bidding Questions</h2>
        <div class="faq-item">
            <div class="faq-question">
                <h3>How do I place a bid?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>To place a bid, first make sure you're logged in. Browse our auctions, click on an item you're interested in, and enter your bid amount. The system will automatically track if you're the highest bidder.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>Can I retract a bid?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>Bids are generally final. However, if you've made an error, contact our support team immediately. We'll review your request on a case-by-case basis.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>What happens if I win an auction?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>If you win an auction, you'll receive a notification. You'll need to complete payment within the specified timeframe. Once payment is confirmed, the seller will ship your item.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>How do I know if I've been outbid?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>You'll receive an email notification if someone outbids you. You can also check your "My Bids" page to see the status of all your active bids.</p>
            </div>
        </div>
    </div>

    <div class="faq-section">
        <h2>Selling Questions</h2>
        <div class="faq-item">
            <div class="faq-question">
                <h3>How do I list an item for auction?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>First, register as a Seller. Then, go to your seller dashboard and click "Create New Listing". Fill in the item details, upload photos, set a starting price and auction duration, and submit. Your item will be reviewed and then go live.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>What fees do sellers pay?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>Listing fees vary by category. We charge a small commission only when your item sells successfully. There are no upfront costs to list items.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>When do I get paid?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>Once the buyer completes payment and the item is confirmed as delivered, payment will be processed to your account. This typically takes 3-5 business days after delivery confirmation.</p>
            </div>
        </div>
    </div>

    <div class="faq-section">
        <h2>Payment & Security</h2>
        <div class="faq-item">
            <div class="faq-question">
                <h3>What payment methods do you accept?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>We accept all major credit cards, debit cards, and bank transfers. All payments are processed securely through our encrypted payment gateway.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>Is my personal information secure?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>Absolutely! We use industry-standard encryption to protect your personal and financial information. Your data is never shared with third parties without your consent. Read our Privacy Policy for more details.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <h3>What if I have a dispute with a seller or buyer?</h3>
                <span class="faq-toggle">+</span>
            </div>
            <div class="faq-answer">
                <p>We have a dedicated complaint resolution system. You can file a complaint through your account, and our complaint officers will investigate and help resolve the issue fairly.</p>
            </div>
        </div>
    </div>

    <div class="contact-cta">
        <h2>Still have questions?</h2>
        <p>Our support team is here to help you!</p>
        <a href="contact.php" class="cta-button">Contact Support</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        const toggle = item.querySelector('.faq-toggle');
        
        question.addEventListener('click', function() {
            const isOpen = item.classList.contains('active');
            
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                    otherItem.querySelector('.faq-toggle').textContent = '+';
                }
            });
            
            // Toggle current item
            if (isOpen) {
                item.classList.remove('active');
                toggle.textContent = '+';
            } else {
                item.classList.add('active');
                toggle.textContent = '−';
            }
        });
    });
});
</script>

<?php include("include/footer.php"); ?>




