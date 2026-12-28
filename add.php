++
<?php
require __DIR__ . '/connect.php';

$errors = [];
$courseName = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($courseName === '' || mb_strlen($courseName) > 100) {
        $errors[] = 'Course name is required (maximum 100 characters).';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'INSERT INTO courses (course_name, description)
             VALUES (:course_name, :description)'
        );

        $stmt->execute([
            'course_name' => $courseName,
            'description' => $description
        ]);

        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<h2>Add New Course</h2>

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

    <button type="submit">Add Course</button>

</form>

<?php require __DIR__ . '/footer.php'; ?>
