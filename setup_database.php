<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$servername", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read and execute the SQL file
    $sql = file_get_contents('database.sql');
    $pdo->exec($sql);
    
    echo "Database and tables created successfully!";
} catch(PDOException $e) {
    die("Error setting up database: " . $e->getMessage());
}
?>