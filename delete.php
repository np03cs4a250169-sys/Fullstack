
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM courses WHERE course_id = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM courses WHERE course_id = :id'
        );

        $stmt->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'Course could not be deleted.';
    }
}

require __DIR__ . '/header.php';
?>

<h2>Delete Course</h2>

<?php if ($error): ?>
    <p class="errors"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>
    Are you sure you want to delete
    <strong><?= htmlspecialchars($course['course_name']) ?></strong>?
</p>

<form method="post" class="form-card">

    <button type="submit" class="danger">
        Yes, Delete
    </button>

    <a href="index.php">Cancel</a>

</form>

<?php require __DIR__ . '/footer.php'; ?>
