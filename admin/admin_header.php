<?php
// This check is the security guard for all admin pages
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// We're inside /admin/, so paths go up one level
$public_path = '../public/';
$css_path = $public_path . 'css/style.css';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lexicon Admin - <?php echo $page_title ?? 'Dashboard'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $css_path; ?>">
    <link rel="stylesheet" href="admin_style.css"> </head>
<body>

    <header class="admin-header">
        <div class="logo">
            <a href="admin_dashboard.php">Lexicon Admin</a>
        </div>
        <div class="admin-user">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</span>
            <a href="logout.php" class="btn-secondary">Logout</a>
        </div>
    </header>

    <div class="admin-container">
        <nav class="admin-sidebar">
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="admin_orders.php">View Orders</a></li>
                <li><a href="admin_products.php">Manage Products</a></li>
            </ul>
        </nav>

        <main class="admin-content">
          