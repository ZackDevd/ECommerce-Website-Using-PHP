<?php
require_once 'includes/db_connect.php';

echo "<h1>Admin User Setup Script</h1>";

// 1. The credentials we want
$username = 'admin';
$password = 'admin123'; 
$email = 'admin@lexicon.com';

// 2. Create the secure hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<p>Generated Hash: " . htmlspecialchars($hashed_password) . "</p>";

try {
    // 3. Delete old admin if exists (to avoid duplicates)
    $stmt = $pdo->prepare("DELETE FROM users WHERE username = ?");
    $stmt->execute([$username]);
    echo "<p>Old admin user cleared...</p>";

    // 4. Insert the NEW admin user
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$username, $email, $hashed_password]);

    echo "<h2 style='color: green;'>SUCCESS! Admin user created.</h2>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<br><a href='admin/admin_login.php'>Go to Admin Login</a>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>ERROR:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    
    // Specific help for column length error
    if (strpos($e->getMessage(), 'too long') !== false) {
        echo "<p><strong>Fix:</strong> Your password column is too short. Go to phpMyAdmin, Structure tab, and change `password` to <strong>VARCHAR(255)</strong>.</p>";
    }
}
?>