<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Optional: You could retrieve the image path and delete the file from the server using unlink() first.
    
    try {
        // Delete from DB
        $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // If product is in an order, you might get an error (Foreign Key constraint).
        // In a real app, you'd "soft delete" (set active=0). For this project, it's fine.
        die("Error: Cannot delete product because it is part of an existing order.");
    }
}

header("Location: admin_products.php");
exit;
?>