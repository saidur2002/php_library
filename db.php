<?php
// db.php — central DB connection (include this in every PHP page that needs DB)
$host = "localhost";
$user = "root";     // XAMPP default
$pass = "";         // XAMPP default
$db   = "library_db"; // change if you used a different DB name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
