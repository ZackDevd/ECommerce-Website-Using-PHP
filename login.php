<?php
// Set the page title
$page_title = 'Login to Your Account';

// Include the header
require_once 'includes/header.php';
?>

<div class="form-container">
    <h1>Customer Login</h1>

    <?php
    // Show success message from registration
    if (isset($_SESSION['success_message'])) {
        echo '<div class="success-message">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
    }

    // Show error message from a failed login attempt
    if (isset($_SESSION['error_message'])) {
        echo '<div class="error-message">' . $_SESSION['error_message'] . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <form action="login_process.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    
    <p class="form-message">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</div>

<?php
// Include the footer
require_once 'includes/footer.php';
?>