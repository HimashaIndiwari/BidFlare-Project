<?php
session_start();
$pageTitle = "Contact Us";
$additionalCSS = ["styles/contact_us.css"];
include("include/header.php");
?>

<style>
/* ===== Body & Layout ===== */
body {
    background-color: #9C2007; /* Dark red background */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    color: #fff;
}

main {
    flex: 1;
}

/* ===== Contact Section ===== */
.contact-section {
    max-width: 700px;
    margin: 60px auto;
    padding: 40px 30px; /* Reduced padding for compact look */
    background: rgba(0,0,0,0.8); /* dark overlay */
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.7);
    transition: all 0.3s ease;
}

.contact-section h1 {
    text-align: center;
    font-size: 2.8rem; /* Slightly smaller */
    color: #FFD700;
    margin-bottom: 25px; /* Reduced gap between heading and form */
    letter-spacing: 1px;
    text-shadow: 1px 1px 6px rgba(0,0,0,0.6);
}

/* ===== Form Styling ===== */
.contact-form {
    display: flex;
    flex-direction: column;
    gap: 20px; /* Slightly tighter spacing */
}

.form-group {
    display: flex;
    flex-wrap: wrap;
    gap: 15px; /* Reduced gap */
}

.form-group input,
.form-group textarea {
    flex: 1;
    padding: 10px 10px; /* Slightly smaller for compact look */
    border-radius: 12px;
    border: none;
    background: #330000;
    color: #fff;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    box-shadow: 0 0 8px #FFD700;
}

textarea {
    min-height: 140px; /* Slightly smaller */
    resize: vertical;
}

/* ===== Submit Button ===== */
button[type="submit"] {
    background: linear-gradient(45deg, #FFD700, #FFCC00);
    color: #000;
    font-weight: bold;
    padding: 14px 32px; /* Slightly smaller */
    font-size: 1.15rem;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    align-self: flex-start;
}

button[type="submit"]:hover {
    background: linear-gradient(45deg, #FFCC00, #E6B800);
    transform: translateY(-3px);
}

/* ===== Success & Error Messages ===== */
.success-message, .error-message {
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
    font-size: 1rem;
}

.success-message {
    background: #D4AF37;
    color: #0D0D0D;
}

.error-message {
    background: #ff6b6b;
    color: #fff;
}

/* ===== Footer Fix ===== */
footer {
    background: #330000;
    color: #fff;
    padding: 20px 0;
    text-align: center;
    box-shadow: 0 -5px 20px rgba(0,0,0,0.5);
}

/* ===== Responsive ===== */
@media(max-width: 768px){
    .form-group {
        flex-direction: column;
    }
}
</style>

<main>
    <section class="contact-section">
        <h1>Contact Us</h1>

        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="success-message">
                <p>✓ Your message has been sent successfully! We'll get back to you soon.</p>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
            <div class="error-message">
                <p>✗ There was an error sending your message. Please try again.</p>
            </div>
        <?php endif; ?>
        
        <form action="contact_handler.php" method="post" class="contact-form">
            <div class="form-group">
                <input type="text" name="full-name" placeholder="Full name" required>
                <input type="text" name="salutation" placeholder="Salutation">
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email address" required>
                <input type="tel" name="telephone" placeholder="Telephone">
            </div>
            <div class="form-group">
                <textarea name="description" placeholder="Description" required></textarea>
            </div>
            <button type="submit">Submit</button>
        </form>
    </section>
</main>

<?php include("include/footer.php"); ?>
