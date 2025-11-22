<?php
// Set the page title
$page_title = 'My Dashboard';

// Include the header
require_once 'includes/header.php';

// ** THE MOST IMPORTANT SECURITY CHECK **
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit; 
}
?>

<div class="dashboard-container">
    
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    
    <p class="dashboard-intro">This is your personal dashboard. From here you can manage your orders and profile details.</p>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h3>My Orders</h3>
            <p>You have no recent orders.</p>
            <a href="my_orders.php" class="btn-secondary">View All Orders</a>
        </div>
        
        <div class="dashboard-card">
            <h3>My Profile</h3>
            <p>Manage your shipping address and password.</p>
            <a href="profile.php" class="btn-secondary">Edit Profile</a>
        </div>
    </div>
    
    <div class="dashboard-logout">
        <a href="logout.php">Logout</a>
    </div>
</div>

<?php
// Include the footer
require_once 'includes/footer.php';
?>