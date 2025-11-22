<?php
// We must start the session to get user and cart data
session_start();

// Include the database connection
require_once 'includes/db_connect.php';

// --- 1. Security & Data Validation ---

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please login to place an order.";
    header("Location: login.php");
    exit;
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: checkout.php");
    exit;
}

// Check if the cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Get all data
$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

// Get shipping data from the form
$full_name = $_POST['full_name'];
$address = $_POST['address'];
$city = $_POST['city'];
$zip = $_POST['zip'];
$payment_method = $_POST['payment_method'];

// Combine address into one string
$shipping_address = "$full_name, $address, $city, $zip";

// --- 2. "Real-World" Price & Stock Check ---
// We must re-check prices and stock from the DB, not the session,
// to prevent errors or fraud (e.g., user has a stale cart).

try {
    $product_ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Fetch as [product_id => product_row]

    $grand_total = 0;

    foreach ($cart as $product_id => $quantity) {
        // Check if product still exists
        if (!isset($products[$product_id])) {
            throw new Exception("Product with ID $product_id is no longer available.");
        }
        
        $product = $products[$product_id];
        
        // Check stock
        if ($quantity > $product['stock_quantity']) {
            throw new Exception("Not enough stock for " . $product['name']);
        }
        
        // Calculate total using the *database price*
        $grand_total += $product['price'] * $quantity;
    }

    // --- 3. THE DATABASE TRANSACTION ---
    
    // Start the transaction
    $pdo->beginTransaction();

    // Step A: Insert into `orders` table
    $stmt = $pdo->prepare(
        "INSERT INTO orders (user_id, total_amount, status, shipping_address) 
         VALUES (?, ?, ?, ?)"
    );
    // For COD, status is 'Pending'. If it was a card, it might be 'Processing'
    $stmt->execute([$user_id, $grand_total, 'Pending', $shipping_address]);
    
    // Get the new order_id we just created
    $order_id = $pdo->lastInsertId();

    // Step B: Loop through the cart and insert into `order_items`
    //         AND update the `products` stock
    
    $stmt_items = $pdo->prepare(
        "INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) 
         VALUES (?, ?, ?, ?)"
    );
    
    $stmt_stock = $pdo->prepare(
        "UPDATE products SET stock_quantity = stock_quantity - ? 
         WHERE product_id = ?"
    );

    foreach ($cart as $product_id => $quantity) {
        $product = $products[$product_id];
        
        // Insert the item into order_items
        $stmt_items->execute([
            $order_id,
            $product_id,
            $quantity,
            $product['price'] // Price at the time of purchase
        ]);
        
        // Update the stock
        $stmt_stock->execute([$quantity, $product_id]);
    }

    // Step C: If all queries were successful, COMMIT the changes
    $pdo->commit();

    // --- 4. Success & Cleanup ---

    // Clear the shopping cart
    unset($_SESSION['cart']);
    
    // Redirect to a "Thank You" page
    header("Location: order_success.php?id=" . $order_id);
    exit;

} catch (Exception $e) {
    // --- 5. Error Handling ---
    
    // If *anything* went wrong, ROLLBACK all changes
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Send user back to checkout with an error
    $_SESSION['error_message'] = "Order failed: " . $e->getMessage();
    header("Location: checkout.php");
    exit;
}
?>