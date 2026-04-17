<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch all courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY course_code");
$courses = $stmt->fetchAll();

// Fetch all registrations with student and course info
$stmt_reg = $pdo->query("
    SELECT r.*, s.full_name, s.email, c.course_code, c.course_name
    FROM registrations r
    JOIN students s ON r.student_id = s.student_id
    JOIN courses c ON r.course_id = c.course_id
    ORDER BY r.registration_date DESC
");
$registrations = $stmt_reg->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Admin Panel</span>
            <div class="navbar-nav ms-auto">
                <a href="add_course.php" class="btn btn-success btn-sm">Add New Course</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manage Courses</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Credits</th>
                    <th>Instructor</th>
                    <th>Capacity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course['course_id'] ?></td>
                    <td><?= htmlspecialchars($course['course_code']) ?></td>
                    <td><?= htmlspecialchars($course['course_name']) ?></td>
                    <td><?= $course['credits'] ?></td>
                    <td><?= htmlspecialchars($course['instructor']) ?></td>
                    <td><?= $course['capacity'] ?></td>
                    <td>
                        <a href="edit_course.php?id=<?= $course['course_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_course.php?id=<?= $course['course_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2 class="mt-5">Registrations</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Registered On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $reg): ?>
                <tr>
                    <td><?= htmlspecialchars($reg['full_name']) ?></td>
                    <td><?= htmlspecialchars($reg['email']) ?></td>
                    <td><?= htmlspecialchars($reg['course_code']) ?> - <?= htmlspecialchars($reg['course_name']) ?></td>
                    <td><?= $reg['status'] ?></td>
                    <td><?= date('d M Y', strtotime($reg['registration_date'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
