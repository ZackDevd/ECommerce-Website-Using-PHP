<?php
// We must start the session to use session variables
session_start();

// 1. Include the Database Connection
require_once 'includes/db_connect.php';

// 2. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // 4. Find the user by username
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // 5. Verify the user and password
        // $user is true if a user was found
        // password_verify() securely checks the hashed password
        if ($user && password_verify($password, $user['password'])) {

            // SUCCESS!
            // Store user info in the session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            
            // **Redirect to the customer dashboard**
            header("Location: dashboard.php");
            exit;

        } else {
            // FAILURE!
            // Set an error message and redirect back to the login page
            $_SESSION['error_message'] = "Invalid username or password.";
            header("Location: login.php");
            exit;
        }

    } catch (PDOException $e) {
        // Handle database errors
        $_SESSION['error_message'] = "A database error occurred: " . $e->getMessage();
        header("Location: login.php");
        exit;
    }

} else {
    // If someone tries to access this file directly, send them away
    header("Location: index.php");
    exit;
}
?>