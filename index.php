<?php
require_once 'config/database.php';

try {
    $pdo = Database::getConnection();
    echo "<h1>✔ eShop — Database connected!</h1>";
    echo "<p>PHP " . PHP_VERSION . " | MySQL OK</p>";
} catch (Exception $e) {
    echo "<h1>❌ Connection failed</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
