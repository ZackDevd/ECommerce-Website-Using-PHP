<?php
// 1. Include DB connection and header
require_once 'includes/db_connect.php';

// 2. Check if an ID is set
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // A "real-world" site would show a 404 page
    die("Error: No product ID specified.");
}

$product_id = $_GET['id'];

// 3. Fetch the product from the DB
try {
    // Use a prepared statement to prevent SQL injection!
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ? AND stock_quantity > 0");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        die("Error: Product not found or is out of stock.");
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// 4. Set the Page Title
$page_title = htmlspecialchars($product['name']); // Set title to product name

// 5. Include the Header
require_once 'includes/header.php';
?>

<style>
.product-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}
.product-image img {
    width: 100%;
    border-radius: 8px;
    border: 1px solid #E0E0E0;
}
.product-details h1 {
    font-family: 'Lora', serif;
    font-size: 2.5rem;
    color: #2F4858;
    margin-top: 0;
}
.product-details .price {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2F4858;
    margin: 1rem 0;
}
.product-details .description {
    font-size: 1.1rem;
    color: #555;
    line-height: 1.6;
}
.cart-form {
    margin-top: 2rem;
    display: flex;
    align-items: center;
}
.cart-form label {
    font-weight: bold;
    margin-right: 1rem;
}
.cart-form input[type="number"] {
    width: 70px;
    padding: 0.75rem;
    border: 1px solid #E0E0E0;
    border-radius: 4px;
    font-size: 1rem;
}
/* Use the .btn class we already have */
.cart-form .btn {
    width: auto; /* Override the 100% width */
    margin-left: 1.5rem;
}
</style>

<div class="product-container">
    <div class="product-image">
        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    
    <div class="product-details">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="price">
            ₹<?php echo htmlspecialchars($product['price']); ?>
        </div>
        
        <div class="description">
            <p><?php echo htmlspecialchars($product['description']); ?></p>
        </div>

        <form action="cart_process.php" method="POST" class="cart-form">
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
            </div>
            
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            
            <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
        </form>

    </div>
</div>

<?php
// 6. Include the Footer
require_once 'includes/footer.php';
?>