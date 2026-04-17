<?php include 'includes/header.php';
require_once 'includes/db.php';

// Fetch all courses with enrolled count
$stmt = $pdo->query("
    SELECT c.*, 
           (SELECT COUNT(*) FROM registrations WHERE course_id = c.course_id AND status = 'enrolled') AS enrolled
    FROM courses c
    ORDER BY c.course_code
");
$courses = $stmt->fetchAll();
?>

<h2>Available Courses</h2>
<div class="row">
    <?php foreach ($courses as $course): ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($course['course_code']) ?>: <?= htmlspecialchars($course['course_name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars(substr($course['description'], 0, 100)) ?>...</p>
                    <p><strong>Credits:</strong> <?= $course['credits'] ?> | <strong>Instructor:</strong> <?= htmlspecialchars($course['instructor']) ?></p>
                    <p><strong>Seats:</strong> <?= $course['enrolled'] ?>/<?= $course['capacity'] ?></p>
                    <a href="course_details.php?id=<?= $course['course_id'] ?>" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
