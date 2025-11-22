<?php
// Set the page title
$page_title = 'My Shopping Cart';

// Include the header
require_once 'includes/header.php';
// Include the database connection
require_once 'includes/db_connect.php';

// Check if the cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='form-container' style='text-align: center;'>";
    echo "<h1>My Cart</h1>";
    echo "<p>Your shopping cart is empty.</p>";
    echo "<a href='index.php' class='btn'>Continue Shopping</a>";
    echo "</div>";
} else {
    // 1. Get all product IDs from the session cart
    $product_ids = array_keys($_SESSION['cart']);
    
    // 2. Create the SQL placeholders (?, ?, ?) for the IN query
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    // 3. Prepare and execute the query to get all product details at once
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
        $stmt->execute($product_ids);
        $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Database query failed: " . $e->getMessage());
    }
    
    // Initialize totals
    $grand_total = 0;
?>

<h1>My Shopping Cart</h1>

<table class="cart-table">
    <thead>
        <tr>
            <th colspan="2">Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cart_products as $product): ?>
            <?php
            // Get the quantity from the session
            $product_id = $product['product_id'];
            $quantity = $_SESSION['cart'][$product_id];
            
            // Calculate totals
            $line_total = $product['price'] * $quantity;
            $grand_total += $line_total;
            ?>
            <tr>
                <td class="cart-img">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </td>
                <td>
                    <?php echo htmlspecialchars($product['name']); ?>
                </td>
                <td>
                    ₹<?php echo number_format($product['price'], 2); ?>
                </td>
                <td>
                    <?php echo $quantity; ?>
                </td>
                <td>
                    ₹<?php echo number_format($line_total, 2); ?>
                </td>
                <td>
                    <a href="cart_remove.php?id=<?php echo $product_id; ?>" class="remove-link">Remove</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="cart-summary">
    <h2>Cart Total: ₹<?php echo number_format($grand_total, 2); ?></h2>
    <a href="checkout.php" class="btn">Proceed to Checkout</a>
</div>

<?php
} // End of the "else" (cart is not empty)

// Include the footer
require_once 'includes/footer.php';
?>