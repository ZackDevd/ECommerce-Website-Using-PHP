<?php
$page_title = 'Dashboard';
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// --- Dashboard Stats Logic ---
try {
    // 1. Get Total Sales
    $stmt_sales = $pdo->query("SELECT SUM(total_amount) as total_sales FROM orders WHERE status = 'Delivered'");
    $total_sales = $stmt_sales->fetchColumn();

    // 2. Get New Orders
    $stmt_orders = $pdo->query("SELECT COUNT(order_id) as new_orders FROM orders WHERE status = 'Pending'");
    $new_orders = $stmt_orders->fetchColumn();

    // 3. Get Total Customers
    $stmt_users = $pdo->query("SELECT COUNT(user_id) as total_users FROM users WHERE role = 'customer'");
    $total_users = $stmt_users->fetchColumn();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<h2>Admin Dashboard</h2>

<div class="dashboard-stats-grid">
    <div class="stat-card">
        <h3>Total Revenue</h3>
        <p>₹<?php echo number_format($total_sales ?? 0, 2); ?></p>
    </div>
    <div class="stat-card">
        <h3>New Orders</h3>
        <p><?php echo $new_orders ?? 0; ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Customers</h3>
        <p><?php echo $total_users ?? 0; ?></p>
    </div>
</div>

<div class="admin-card">
    <h3>Quick Links</h3>
    <p>Manage your store from here.</p>
    <a href="admin_orders.php" class="btn">View New Orders</a>
    <a href="admin_products.php" class="btn-secondary">Manage Products</a>
</div>

<?php 
require_once 'admin_footer.php'; 
?>