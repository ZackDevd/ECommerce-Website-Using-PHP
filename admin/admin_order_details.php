<?php
$page_title = 'Order Details';
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// 1. Get the Order ID
if (!isset($_GET['id'])) {
    echo "No order ID specified.";
    exit;
}
$order_id = $_GET['id'];

// --- 2. HANDLE STATUS UPDATE (POST Request) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->execute([$new_status, $order_id]);
        $success_msg = "Order status updated to " . htmlspecialchars($new_status);
    } catch (PDOException $e) {
        $error_msg = "Error updating status: " . $e->getMessage();
    }
}

// --- 3. FETCH DATA ---

try {
    // A. Fetch Order & User Details
    $stmt = $pdo->prepare("
        SELECT orders.*, users.username, users.email 
        FROM orders 
        JOIN users ON orders.user_id = users.user_id 
        WHERE orders.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo "Order not found.";
        require_once 'admin_footer.php';
        exit;
    }

    // B. Fetch Order Items (Products)
    $stmt_items = $pdo->prepare("
        SELECT order_items.*, products.name, products.image_url 
        FROM order_items 
        JOIN products ON order_items.product_id = products.product_id 
        WHERE order_items.order_id = ?
    ");
    $stmt_items->execute([$order_id]);
    $items = $stmt_items->fetchAll();

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}
?>

<div class="admin-container-grid">
    
    <div class="admin-card">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #eee; padding-bottom:1rem; margin-bottom:1rem;">
            <h2 style="border:none; margin:0;">Order #<?php echo $order['order_id']; ?></h2>
            
            <span class="status-badge status-<?php echo strtolower($order['status']); ?>" style="font-size: 1rem;">
                <?php echo htmlspecialchars($order['status']); ?>
            </span>
        </div>

        <?php if(isset($success_msg)) echo "<p style='color:green; font-weight:bold;'>$success_msg</p>"; ?>

        <form method="POST" style="background:#f9f9f9; padding:1rem; border-radius:4px; margin-bottom:1.5rem;">
            <label style="font-weight:bold;">Update Status:</label>
            <div style="display:flex; gap:10px; margin-top:0.5rem;">
                <select name="status" style="padding:0.5rem; flex-grow:1;">
                    <option value="Pending" <?php if($order['status']=='Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Shipped" <?php if($order['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                    <option value="Delivered" <?php if($order['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                    <option value="Cancelled" <?php if($order['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>
                <button type="submit" name="update_status" class="btn-small">Update</button>
            </div>
        </form>

        <h3>Customer Details</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p><strong>Date:</strong> <?php echo date('M j, Y, g:i a', strtotime($order['order_date'])); ?></p>
        
        <h3>Shipping Address</h3>
        <p style="line-height:1.6; background:#eee; padding:10px; border-radius:4px;">
            <?php echo htmlspecialchars($order['shipping_address']); ?>
        </p>
    </div>

    <div class="admin-card">
        <h3>Order Items</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <img src="../<?php echo htmlspecialchars($item['image_url']); ?>" style="width:40px; height:40px; object-fit:cover; border-radius:4px;">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </div>
                        </td>
                        <td>₹<?php echo number_format($item['price_at_purchase'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>₹<?php echo number_format($item['price_at_purchase'] * $item['quantity'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="background-color:#FAFAFA; font-weight:bold;">
                    <td colspan="3" style="text-align:right;">Grand Total:</td>
                    <td style="color:#2F4858; font-size:1.1rem;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<?php require_once 'admin_footer.php'; ?>