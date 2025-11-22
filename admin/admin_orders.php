<?php
$page_title = 'Manage Orders';
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// Fetch all orders, joining with users to get the username
try {
    $sql = "SELECT orders.*, users.username 
            FROM orders 
            JOIN users ON orders.user_id = users.user_id 
            ORDER BY orders.order_date DESC";
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching orders: " . $e->getMessage();
}
?>

<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>All Orders</h2>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Status</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No orders found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($order['username']); ?></td>
                        <td><?php echo date('M j, Y, g:i a', strtotime($order['order_date'])); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                        </td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <a href="admin_order_details.php?id=<?php echo $order['order_id']; ?>" class="btn-small">View Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'admin_footer.php'; ?>