
<?php
session_start();
require_once "db.php";

// Check if the request uses POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

// Get student ID
$id = $_POST['id'] ?? '';

// Validate student ID
if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    $_SESSION['error'] = "Invalid student ID.";
    header("Location: index.php");
    exit;
}

// Check if student exists
$sql = "SELECT * FROM students WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    $_SESSION['error'] = "Student record not found.";
    header("Location: index.php");
    exit;
}

// Delete student
try {

    $sql = "DELETE FROM students WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id]);

    $_SESSION['success'] = "Student successfully deleted!";

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['error'] = "Unable to delete student.";
}

// Return to student records
header("Location: index.php");
exit;
?>
