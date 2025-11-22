<?php session_start(); // Start the session on every page ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Lexicon'; // Default title if not set ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

    <header class="header">
        <a href="index.php" class="logo">Lexicon</a>
        <nav class="nav">
            <a href="index.php">Shop</a>
            <a href="cart.php">Cart (0)</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">My Account</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>

        </nav>
    </header>

    <main class="container">