<?php
session_start();
include("include/connection.php");

// Fetch active products
$queryProduct = "SELECT * FROM Product WHERE status = 'active'";
$resultProduct = mysqli_query($connection, $queryProduct);
if (!$resultProduct) {
    die("Failed to fetch products: " . mysqli_error($connection));
}

// Group products by category
$productsByCategory = [];
while ($row = mysqli_fetch_assoc($resultProduct)) {
    $category = $row['Category'];
    $productsByCategory[$category][] = $row; // Grouping products by category
}

$pageTitle = "Products";
$additionalCSS = ["styles/product.css"];
include("include/header.php");
?>

    <div class="all-wrapper">
        <?php foreach ($productsByCategory as $category => $products) : ?>
            <div class="category-section">
                <h2><?php echo htmlspecialchars($category); ?></h2>
                <div class="category-products">
                    <?php foreach ($products as $product) : ?>
                        <div class='product-wrapper'>
                            <div>
                                <img src='<?php echo "images/" . htmlspecialchars($product['Product_Image']); ?>' alt='Product Image' style='width:100px; height:auto;'>
                            </div>
                            <p><?php echo htmlspecialchars($product['Product_name']); ?></p>
                            <p><?php echo htmlspecialchars($product['Description']); ?></p>
                            <p>RS. <?php echo htmlspecialchars($product['Starting_price']); ?></p>
                            <button class="btn">Buy Now</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    

<?php include("include/footer.php"); ?>
