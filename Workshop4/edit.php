
<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course details
$stmt = $pdo->prepare("
    SELECT course.*, level.level_name
    FROM course
    LEFT JOIN level ON course.level_id = level.level_id
    WHERE course.course_id = ?
");

$stmt->execute([$id]);
$record = $stmt->fetch();

if (!$record) {
    exit("Course not found.");
}

// Get available difficulty levels
$levelStmt = $pdo->query("SELECT * FROM level");
$levels = $levelStmt->fetchAll();

// Set existing course details
$name = $record['title'];
$description = $record['description'];
$altText = $record['DifficultyLevel'];
$level = $record['level_id'];
$duration = $record['length_weeks'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText = trim($_POST['alt_text'] ?? '');
    $level = filter_var($_POST['level'] ?? '', FILTER_VALIDATE_INT);
    $duration = trim($_POST['duration'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = "Course name is required and must not exceed 100 characters.";
    }

    // Check selected level
    $selectedLevel = null;

    foreach ($levels as $option) {
        if ($option['level_id'] == $level) {
            $selectedLevel = $option;
            break;
        }
    }

    if (!$selectedLevel) {
        $errors[] = "Choose a valid difficulty level.";
    }

    $durationNumber = filter_var($duration, FILTER_VALIDATE_INT);

    if ($durationNumber === false || $durationNumber < 1 || $durationNumber > 520) {
        $errors[] = "Duration must be between 1 and 520 weeks.";
    }

    $newImage = null;

    if (!$errors) {
        $newImage = uploadCourseImage($errors);
    }

    if (!$errors) {

        try {

            if ($newImage !== null) {

                $update = $pdo->prepare("
                    UPDATE course SET
                    title = :name,
                    description = :description,
                    DifficultyLevel = :alt,
                    level_id = :level,
                    length_weeks = :duration,
                    Image = :image
                    WHERE course_id = :id
                ");

                $update->execute([
                    'name' => $name,
                    'description' => $description,
                    'alt' => $selectedLevel['level_name'],
                    'level' => $level,
                    'duration' => $durationNumber,
                    'image' => $newImage,
                    'id' => $id
                ]);

                removeCourseImage($record['Image']);

            } else {

                $update = $pdo->prepare("
                    UPDATE course SET
                    title = :name,
                    description = :description,
                    DifficultyLevel = :alt,
                    level_id = :level,
                    length_weeks = :duration
                    WHERE course_id = :id
                ");

                $update->execute([
                    'name' => $name,
                    'description' => $description,
                    'alt' => $selectedLevel['level_name'],
                    'level' => $level,
                    'duration' => $durationNumber,
                    'id' => $id
                ]);
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($newImage !== null) {
                removeCourseImage($newImage);
            }

            error_log($e->getMessage());

            $errors[] = "Course could not be updated.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Bic learning platform</h1>
    <nav>
        <a href="index.php">Home / Courses</a>
    </nav>
</header>

<main class="form-page">

    <h2>Edit Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form class="course-form" method="post" enctype="multipart/form-data">

        <label for="name">Course name</label>

        <input id="name" name="name" type="text"
               maxlength="100" required
               value="<?= e($name) ?>">

        <label for="description">Description</label>

        <textarea id="description" name="description"
                  rows="5"><?= e($description) ?></textarea>

        <label for="alt_text">Difficulty level</label>

        <select id="level" name="level" required>

            <?php foreach ($levels as $option): ?>

                <option value="<?= e($option['level_id']) ?>"
                    <?= $level == $option['level_id'] ? 'selected' : '' ?>>

                    <?= e($option['level_name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label for="duration">Duration (weeks)</label>

        <input id="duration" name="duration" type="number"
               min="1" max="520" required
               value="<?= e($duration) ?>">

        <label for="file">Replace image (optional)</label>

        <input id="file" name="file" type="file"
               accept="image/jpeg,image/png,image/webp">

        <?php if (!empty($record['Image'])): ?>

            <p>Current image:</p>

            <img class="current-image-preview"
                 src="<?= e($record['Image']) ?>"
                 alt="<?= e($name) ?>">

        <?php endif; ?>

        <div class="form-actions">

            <button type="submit">Save Changes</button>

            <a class="cancel-link" href="index.php">Cancel</a>

        </div>

    </form>

</main>

<footer>
    <h2>Bic learning platform</h2>
</footer>

</body>
</html>
