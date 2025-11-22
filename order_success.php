<?php
$page_title = 'Order Successful';
require_once 'includes/header.php';

// Check if an order ID is present
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$order_id = htmlspecialchars($_GET['id']);
?>

<div class="form-container" style="text-align: center;">
    <h1>Thank You!</h1>
    
    <div class="success-message" style="display:block; margin-bottom: 1.5rem;">
        Your order has been placed successfully.
    </div>

    <p>Your Order ID is: <strong><?php echo $order_id; ?></strong></p>
    <p>You will receive a confirmation email shortly.</p>
    
    <a href="index.php" class="btn" style="margin-top: 1.5rem;">Continue Shopping</a>
</div>

<?php require_once 'includes/footer.php'; ?>