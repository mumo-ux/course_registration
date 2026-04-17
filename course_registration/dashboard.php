<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch registered courses
$stmt = $pdo->prepare("
    SELECT c.*, r.registration_date 
    FROM registrations r
    JOIN courses c ON r.course_id = c.course_id
    WHERE r.student_id = ? AND r.status = 'enrolled'
");
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll();

include 'includes/header.php';
?>

<h2>My Dashboard</h2>
<p>Welcome, <strong><?= htmlspecialchars($_SESSION['student_name']) ?></strong>!</p>

<h3>My Registered Courses</h3>
<?php if (count($courses) > 0): ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Credits</th>
                <th>Instructor</th>
                <th>Registered On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= htmlspecialchars($course['course_code']) ?></td>
                    <td><?= htmlspecialchars($course['course_name']) ?></td>
                    <td><?= $course['credits'] ?></td>
                    <td><?= htmlspecialchars($course['instructor']) ?></td>
                    <td><?= date('d M Y', strtotime($course['registration_date'])) ?></td>
                    <td>
                        <a href="course_details.php?id=<?= $course['course_id'] ?>" class="btn btn-sm btn-info">View</a>
                        <!-- Drop functionality can be added -->
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>You have not registered for any courses yet. <a href="courses.php">Browse courses</a></p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
