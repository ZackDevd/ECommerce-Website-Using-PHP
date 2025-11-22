<?php
// 1. We MUST start the session to access and modify $_SESSION
session_start();

// 2. Include the database connection (for checking stock)
require_once 'includes/db_connect.php';

// 3. Check if the "add_to_cart" button was clicked and it's a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {

    // 4. Get the data from the form
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // 5. "Real-World" Check: Validate data
    if (empty($product_id) || empty($quantity) || !is_numeric($quantity) || $quantity <= 0) {
        // Bad data, send them back
        header("Location: product.php?id=" . $product_id . "&error=InvalidData");
        exit;
    }

    try {
        // 6. "Real-World" Check: Verify the product exists and check stock
        $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product) {
            die("Error: Product does not exist."); // Or redirect
        }

        // 7. Initialize the cart if it doesn't exist
        // This is a "real-world" best practice
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = []; // Create an empty cart array
        }

        // 8. Check stock vs. quantity requested
        $total_in_cart = 0;
        if (isset($_SESSION['cart'][$product_id])) {
            $total_in_cart = $_SESSION['cart'][$product_id]; // Get qty already in cart
        }

        if (($total_in_cart + $quantity) > $product['stock_quantity']) {
            // Not enough stock
            // Redirect back to product page with an error
            // (We'd build a way to show this error later)
            header("Location: product.php?id=" . $product_id . "&error=OutOfStock");
            exit;
        }

        // 9. *** THE CORE LOGIC: ADD TO CART ***
        if (isset($_SESSION['cart'][$product_id])) {
            // Item is already in cart, just update the quantity
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            // Item is not in cart, add it as a new item
            $_SESSION['cart'][$product_id] = $quantity;
        }

        // 10. Redirect the user to their shopping cart page
        header("Location: cart.php");
        exit;

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }

} else {
    // If not a POST request, send them away
    header("Location: index.php");
    exit;
}
?>