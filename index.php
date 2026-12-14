
<?php
session_start();
require_once "db.php";

// Retrieve student records
$sql = "SELECT * FROM students ORDER BY id DESC";
$stmt = $conn->query($sql);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Success message
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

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

    <title>Student Records</title>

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

    <div class="header">
        <div>
            <h1>Student Records</h1>
            <p>List of all registered students.</p>
        </div>

        <a href="create.php" class="btn add-btn">
            + Add New Student
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="table-card">

        <h3>Registered Students</h3>

        <div class="table-responsive">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Number</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Date Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($students) > 0): ?>

                    <?php foreach ($students as $student): ?>

                        <tr>
                            <td><?= e($student['id']) ?></td>

                            <td>
                                <?= e($student['student_number']) ?>
                            </td>

                            <td>
                                <?= e($student['first_name']) ?>
                            </td>

                            <td>
                                <?= e($student['last_name']) ?>
                            </td>

                            <td>
                                <?= e($student['email']) ?>
                            </td>

                            <td>
                                <?= e($student['course']) ?>
                            </td>

                            <td>
                                <?= e($student['year_level']) ?>
                            </td>

                            <td>
                                <?= e($student['created_at']) ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= e($student['id']) ?>"
                                class="btn add-btn">
                                    Edit
                                </a>

                                <form method="POST"
                                    action="delete.php"
                                    style="display: inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this student?');">

                                    <input type="hidden"
                                        name="id"
                                        value="<?= e($student['id']) ?>">

                                    <button type="submit" class="btn delete-btn">
                                        Delete
                                    </button>

                                </form>
                            </td>



                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="empty">
                            No student records found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="total">
            Total Students: <?= count($students) ?>
        </p>

    </div>

</div>

</body>
</html>
