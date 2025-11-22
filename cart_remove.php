<?php
// 1. We MUST start the session to be able to change it
session_start();

// 2. Check if a product ID was sent in the URL
if (isset($_GET['id'])) {
    
    $product_id = $_GET['id'];

    // 3. Check if the cart session exists AND if that product is in the cart
    if (isset($_SESSION['cart']) && isset($_SESSION['cart'][$product_id])) {
        
        // 4. Remove the item from the cart array
        // unset() is the PHP function to completely remove an item from an array
        unset($_SESSION['cart'][$product_id]);
    }
}

// 5. Send the user back to the cart page, no matter what
// If they see the cart, it will now be updated
header("Location: cart.php");
exit;
?>