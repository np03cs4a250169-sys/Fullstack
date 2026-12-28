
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

$courseName = $course['course_name'];
$description = $course['description'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($courseName === '' || mb_strlen($courseName) > 100) {
        $errors[] = 'Course name is required (maximum 100 characters).';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE courses
             SET course_name = :course_name,
                 description = :description
             WHERE course_id = :id'
        );

        $stmt->execute([
            'course_name' => $courseName,
            'description' => $description,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<h2>Edit Course</h2>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="form-card">

    <label>Course Name</label>
    <input type="text" name="courseName"
           value="<?= htmlspecialchars($courseName) ?>" required>

    <label>Description</label>
    <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

    <button type="submit">Save Changes</button>

</form>

<?php require __DIR__ . '/footer.php'; ?>
