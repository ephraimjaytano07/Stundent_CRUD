
<?php
session_start();
require_once "db.php";

// Get student ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    die("Invalid student ID.");
}

// Validate ID
if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    die("Invalid student ID.");
}

// Get student information
$sql = "SELECT * FROM students WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

$errors = [];

$courses = [
    "BS Information Technology",
    "BS Computer Science",
    "BS Information Systems",
    "BS Computer Engineering",
    "BS Education"
];

// Update student information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];

    // Validation
    if (empty($student_number)) {
        $errors[] = "Student number is required.";
    }

    if (empty($first_name)) {
        $errors[] = "First name is required.";
    }

    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (!in_array($course, $courses)) {
        $errors[] = "Invalid course.";
    }

    if (!filter_var($year_level, FILTER_VALIDATE_INT)
        || $year_level < 1 || $year_level > 4) {
        $errors[] = "Invalid year level.";
    }

    // Update database if valid
    if (empty($errors)) {

        try {

            $sql = "UPDATE students SET
                    student_number = :student_number,
                    first_name = :first_name,
                    last_name = :last_name,
                    email = :email,
                    course = :course,
                    year_level = :year_level
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                'student_number' => $student_number,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'course' => $course,
                'year_level' => $year_level,
                'id' => $id
            ]);

            $_SESSION['success'] = "Student successfully updated!";

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                $errors[] = "Student number already exists.";
            } else {
                $errors[] = "Unable to update student.";
                error_log($e->getMessage());
            }
        }
    }

    // Keep entered values if there are errors
    $student['student_number'] = $student_number;
    $student['first_name'] = $first_name;
    $student['last_name'] = $last_name;
    $student['email'] = $email;
    $student['course'] = $course;
    $student['year_level'] = $year_level;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="navbar">
    <h2>Student Management System</h2>

    <div>
        <a href="index.php">View Students</a>
        <a href="create.php">Add Student</a>
    </div>
</div>

<div class="container">

    <div class="form-card">

        <h2>Edit Student Information</h2>
        <p>Update the student's information below.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="edit.php">

            <input type="hidden" name="id"
                   value="<?= htmlspecialchars($id) ?>">

            <label>Student Number *</label>
            <input type="text" name="student_number"
                   value="<?= htmlspecialchars($student['student_number']) ?>"
                   required>

            <label>First Name *</label>
            <input type="text" name="first_name"
                   value="<?= htmlspecialchars($student['first_name']) ?>"
                   required>

            <label>Last Name *</label>
            <input type="text" name="last_name"
                   value="<?= htmlspecialchars($student['last_name']) ?>"
                   required>

            <label>Email Address *</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($student['email']) ?>"
                   required>

            <label>Course *</label>
            <select name="course" required>
                <option value="">Select Course</option>

                <?php foreach ($courses as $item): ?>
                    <option value="<?= htmlspecialchars($item) ?>"
                        <?= ($student['course'] == $item) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label>Year Level *</label>
            <select name="year_level" required>
                <option value="">Select Year Level</option>

                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= ($student['year_level'] == $i) ? 'selected' : '' ?>>
                        <?= $i ?> Year
                    </option>
                <?php endfor; ?>

            </select>

            <button type="submit" class="btn">
                Update Student
            </button>

            <a href="index.php" class="cancel-btn">Cancel</a>

        </form>

    </div>

</div>

</body>
</html>
