<?php
session_start();

// 1. Include the Database Connection
// We are in /admin/, so we go up one level ('../') to find /includes/
require_once '../includes/db_connect.php';

// 2. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // 4. Prepare and execute the SQL query
        // We are checking for a user that is BOTH 'admin' username AND 'admin' role
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // 5. Verify the user and password
        // (Your debug script proved this now works!)
        if ($user && password_verify($password, $user['password'])) {
            
            // SUCCESS!
            // Store admin info in the session
            $_SESSION['admin_id'] = $user['user_id'];
            $_SESSION['admin_username'] = $user['username'];
            
            // Redirect to the admin dashboard
            header("Location: admin_dashboard.php");
            exit;

        } else {
            // FAILURE! (This shouldn't happen now)
            $_SESSION['login_error'] = "Invalid username, password, or not an admin.";
            header("Location: admin_login.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['login_error'] = "A database error occurred.";
        header("Location: admin_login.php");
        exit;
    }
} else {
    // If not a POST request, send them away
    header("Location: admin_login.php");
    exit;
}
?>