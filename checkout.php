<?php
$page_title = 'Checkout';
require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// 1. SECURITY: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, send them to login page
    $_SESSION['error_message'] = "Please login to complete your order.";
    header("Location: login.php");
    exit;
}

// 2. SECURITY: Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// 3. Fetch Cart Details (Same logic as cart.php to show the summary)
$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($product_ids);
    $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database query failed: " . $e->getMessage());
}

$grand_total = 0;
?>

<div class="checkout-container">
    
    <div class="checkout-form">
        <h1>Checkout</h1>
        <form action="place_order.php" method="POST">
            
            <h3>Shipping Details</h3>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" required></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required>
                </div>
                <div class="form-group">
                    <label for="zip">Zip Code</label>
                    <input type="text" id="zip" name="zip" required>
                </div>
            </div>

            <h3>Payment Method</h3>
            <div class="payment-methods">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="cod" checked>
                    <span class="radio-custom"></span>
                    Cash on Delivery (COD)
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="card">
                    <span class="radio-custom"></span>
                    Credit Card (Simulated)
                </label>
            </div>

            <button type="submit" class="btn btn-block">Place Order</button>
        </form>
    </div>

    <div class="order-summary">
        <h3>Order Summary</h3>
        <div class="summary-items">
            <?php foreach ($cart_products as $product): ?>
                <?php 
                    $qty = $_SESSION['cart'][$product['product_id']];
                    $total = $product['price'] * $qty;
                    $grand_total += $total;
                ?>
                <div class="summary-row">
                    <span><?php echo htmlspecialchars($product['name']); ?> (x<?php echo $qty; ?>)</span>
                    <span>₹<?php echo number_format($total, 2); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="summary-total">
            <span>Total</span>
            <span>₹<?php echo number_format($grand_total, 2); ?></span>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>