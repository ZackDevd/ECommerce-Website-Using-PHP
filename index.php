<?php
// 1. Include the Database Connection
require_once 'includes/db_connect.php';

// 2. Fetch Products
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE stock_quantity > 0");
    $stmt->execute();
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: Could not fetch products. " . $e->getMessage());
}

// 3. Set the Page Title
$page_title = 'Welcome to Lexicon';

// 4. Include the Header
require_once 'includes/header.php';
?>

<section class="hero">
    <h1>Our Collection</h1>
</section>

<section class="product-grid">
    <?php if (empty($products)): ?>
        <p>No products found.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
                    <a href="product.php?id=<?php echo $product['product_id']; ?>" class="product-card-link">
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p><?php echo htmlspecialchars($product['description']); ?></p>
                                <span class="price">₹<?php echo htmlspecialchars($product['price']); ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php
// 5. Include the Footer
require_once 'includes/footer.php';
?>