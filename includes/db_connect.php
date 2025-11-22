<?php

// 1. Database Connection Details
// We use your chosen database name 'lexicon_db'
$host = '127.0.0.1';     // Or 'localhost'
$db_name = 'lexicon_db';
$username = 'root';      // Your MySQL username (default is 'root')
$password = '';          // Your MySQL password (default is empty)
$charset = 'utf8mb4';    // Ensures all characters (like emojis) are saved correctly

// 2. PDO Connection String (DSN)
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

// 3. PDO Options
// These are the "real-world" settings for a professional connection
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,      // Makes PDO throw errors, so you see what's wrong
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // Makes all fetches return as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                     // Disables emulation for true prepared statements
];

// 4. Create the PDO Connection
try {
     $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
     // If connection fails, stop the script and show the error
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// You are now connected! The '$pdo' variable is your connection.
?>