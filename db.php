
<?php

$host = "localhost";
$port = "3307";
$dbname = "student_db";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Database connection failed.");
}

?>
