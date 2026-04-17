<?php include 'includes/header.php';
require_once 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid course ID.');
}
$course_id = $_GET['id'];

// Fetch course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    die('Course not found.');
}

// Get enrolled count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE course_id = ? AND status = 'enrolled'");
$stmt->execute([$course_id]);
$enrolled = $stmt->fetchColumn();

$available = $course['capacity'] - $enrolled;

// Check if student is already registered
$is_registered = false;
if (isset($_SESSION['student_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM registrations WHERE student_id = ? AND course_id = ? AND status = 'enrolled'");
    $stmt->execute([$_SESSION['student_id'], $course_id]);
    $is_registered = $stmt->fetch();
}

// Handle registration request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register']) && isset($_SESSION['student_id'])) {
    if (!$is_registered && $available > 0) {
        $stmt = $pdo->prepare("INSERT INTO registrations (student_id, course_id) VALUES (?, ?)");
        if ($stmt->execute([$_SESSION['student_id'], $course_id])) {
            $success = 'Successfully registered for the course.';
            $enrolled++; // update for display
            $available--;
            $is_registered = true;
        } else {
            $error = 'Registration failed.';
        }
    } else {
        $error = 'You are already registered or no seats available.';
    }
}
?>

<h2><?= htmlspecialchars($course['course_code']) ?>: <?= htmlspecialchars($course['course_name']) ?></h2>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($course['description'])) ?></p>
        <p><strong>Credits:</strong> <?= $course['credits'] ?></p>
        <p><strong>Instructor:</strong> <?= htmlspecialchars($course['instructor']) ?></p>
        <p><strong>Capacity:</strong> <?= $course['capacity'] ?></p>
        <p><strong>Enrolled:</strong> <?= $enrolled ?></p>
        <p><strong>Available Seats:</strong> <?= $available ?></p>

        <?php if (isset($_SESSION['student_id'])): ?>
            <?php if ($is_registered): ?>
                <div class="alert alert-success">You are registered for this course.</div>
            <?php elseif ($available <= 0): ?>
                <div class="alert alert-warning">No seats available.</div>
            <?php else: ?>
                <form method="post">
                    <button type="submit" name="register" class="btn btn-success">Register for this Course</button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">Please <a href="login.php">login</a> to register.</div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <div class="alert alert-success mt-3"><?= $success ?></div>
        <?php endif; ?>
    </div>
</div>

<a href="courses.php" class="btn btn-secondary">Back to Courses</a>

<?php include 'includes/footer.php'; ?>
