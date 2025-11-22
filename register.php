<?php
// Set the page title
$page_title = 'Create Your Account';

// Include the header
require_once 'includes/header.php';
?>

<div class="form-container">
    <h1>Create Account</h1>

    <?php
    // Show error message if it exists in the session
    if (isset($_SESSION['error_message'])) {
        echo '<div class="error-message">' . $_SESSION['error_message'] . '</div>';
        // Unset the error so it doesn't show again
        unset($_SESSION['error_message']);
    }
    ?>

    <form action="register_process.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
    
    <p class="form-message">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>

<?php
// Include the footer
require_once 'includes/footer.php';
?>