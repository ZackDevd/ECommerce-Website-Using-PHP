<?php
session_start();
// We're inside /admin/, so CSS path goes up one level ('../')
$css_path = '../public/css/style.css'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lexicon Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $css_path; ?>">
</head>
<body>

    <div class="form-container" style="margin-top: 10vh;">
        <h1>Lexicon Admin</h1>
        
        <?php
        // Show login error message if it exists
        if (isset($_SESSION['login_error'])) {
            echo '<div class="error-message">' . $_SESSION['login_error'] . '</div>';
            unset($_SESSION['login_error']);
        }
        ?>

        <form action="admin_login_process.php" method="POST">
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
    </div>

</body>
</html>