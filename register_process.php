<?php
// We must start the session to use session variables
session_start();

// 1. Include the Database Connection
require_once 'includes/db_connect.php';

// 2. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Get and sanitize form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 4. *** REAL-WORLD SECURITY: HASH THE PASSWORD ***
    // We never, ever store plain-text passwords.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 5. Check if username or email already exists
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $existing_user = $stmt->fetch();

        if ($existing_user) {
            // User already exists
            $_SESSION['error_message'] = "Username or email already in use.";
            header("Location: register.php");
            exit;
        }

        // 6. Insert the new user into the database
        // The 'role' column will default to 'customer' as we set it in the SQL
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password]);

        // 7. Success: Redirect to the login page with a success message
        // We can use a session variable for this too.
        $_SESSION['success_message'] = "Registration successful! Please login.";
        header("Location: login.php");
        exit;

    } catch (PDOException $e) {
        // Handle database errors
        $_SESSION['error_message'] = "A database error occurred: " . $e->getMessage();
        header("Location: register.php");
        exit;
    }

} else {
    // If someone tries to access this file directly, send them to the homepage
    header("Location: index.php");
    exit;
}
?>