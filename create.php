
<?php
session_start();
require_once "db.php";

$courses = [
    "BS Information Technology",
    "BS Computer Science",
    "BS Information Systems",
    "BS Computer Engineering",
    "BS Education"
];

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $year_level = filter_var(
        $_POST['year_level'] ?? '',
        FILTER_VALIDATE_INT
    );

    $old = [
        'student_number' => $student_number,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'course' => $course,
        'year_level' => $_POST['year_level'] ?? ''
    ];

    // Server-side validation
    if ($student_number == "") {
        $errors[] = "Student number is required.";
    }

    if ($first_name == "") {
        $errors[] = "First name is required.";
    }

    if ($last_name == "") {
        $errors[] = "Last name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!in_array($course, $courses, true)) {
        $errors[] = "Please select a valid course.";
    }

    if ($year_level === false ||
        $year_level < 1 || $year_level > 4) {
        $errors[] = "Year level must be between 1 and 4.";
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO students
                    (student_number, first_name, last_name,
                     email, course, year_level)
                    VALUES
                    (:student_number, :first_name, :last_name,
                     :email, :course, :year_level)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':student_number' => $student_number,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':email' => $email,
                ':course' => $course,
                ':year_level' => $year_level
            ]);

            $_SESSION['success'] =
                "Student successfully registered!";

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $errors[] =
                    "Student number already exists.";
            } else {
                error_log($e->getMessage());
                $errors[] =
                    "Unable to save student record.";
            }
        }
    }

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;

    header("Location: create.php");
    exit;
}

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Student</title>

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

        <h2>Student Registration</h2>
        <p>Fill in the information below to register a student.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="create.php">

            <label>Student Number *</label>
            <input type="text"
                   name="student_number"
                   value="<?= e($old['student_number'] ?? '') ?>"
                   placeholder="Example: 2404148"
                   required>

            <label>First Name *</label>
            <input type="text"
                   name="first_name"
                   value="<?= e($old['first_name'] ?? '') ?>"
                   placeholder="Enter first name"
                   required>

            <label>Last Name *</label>
            <input type="text"
                   name="last_name"
                   value="<?= e($old['last_name'] ?? '') ?>"
                   placeholder="Enter last name"
                   required>

            <label>Email Address *</label>
            <input type="email"
                   name="email"
                   value="<?= e($old['email'] ?? '') ?>"
                   placeholder="example@gmail.com"
                   required>

            <label>Course *</label>
            <select name="course" required>
                <option value="">Select Course</option>

                <?php foreach ($courses as $item): ?>
                    <option value="<?= e($item) ?>"
                        <?= (($old['course'] ?? '') === $item)
                            ? 'selected' : '' ?>>
                        <?= e($item) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Year Level *</label>
            <select name="year_level" required>
                <option value="">Select Year Level</option>

                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= (($old['year_level'] ?? '') == $i)
                            ? 'selected' : '' ?>>
                        <?= $i ?><?= $i == 1 ? 'st' :
                            ($i == 2 ? 'nd' :
                            ($i == 3 ? 'rd' : 'th')) ?> Year
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="btn">
                Register Student
            </button>

            <a href="index.php" class="cancel-btn">
                Back to Student Records
            </a>

        </form>

    </div>

</div>

</body>
</html>
