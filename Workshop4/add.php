<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$name = '';
$description = '';
$altText = '';
$level = 'Beginner';
$duration = '1';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText = trim($_POST['alt_text'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    if ($name === '' || mb_strlen($name) > 150) {
        $errors[] = "Course name is required and must be under 150 characters.";
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = "Choose a valid difficulty level.";
    }

    $durationNumber = filter_var($duration, FILTER_VALIDATE_INT);

    if ($durationNumber === false || $durationNumber < 1 || $durationNumber > 520) {
        $errors[] = "Duration must be between 1 and 520 weeks.";
    }

    $image = null;

    if (!$errors) {
        $image = uploadCourseImage($errors);
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO Courses
                (CourseName, Description, Image, AltText, Level, DurationWeeks)
                VALUES
                (:name, :description, :image, :alt, :level, :duration)"
            );

            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'image' => $image,
                'alt' => $altText,
                'level' => $level,
                'duration' => $durationNumber
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            removeCourseImage($image);

            error_log($e->getMessage());

            $errors[] = "Could not add the course. Check your database columns.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - Bic Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Bic learning platform</h1>
    <nav><a href="index.php">Home / Courses</a></nav>
</header>

<main class="form-page">

    <h2>Add Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form class="course-form" method="post" enctype="multipart/form-data">

        <label for="name">Course name</label>
        <input id="name" name="name" type="text" maxlength="150"
               required value="<?= e($name) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description"
                  rows="5"><?= e($description) ?></textarea>

        <label for="alt_text">Image alt text</label>
        <input id="alt_text" name="alt_text" type="text"
               value="<?= e($altText) ?>">

        <label for="level">Difficulty level</label>

        <select id="level" name="level" required>

            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>

                <option value="<?= e($option) ?>"
                    <?= $level === $option ? 'selected' : '' ?>>

                    <?= e($option) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label for="duration">Duration (weeks)</label>

        <input id="duration" name="duration" type="number"
               min="1" max="520" required value="<?= e($duration) ?>">

        <label for="file">Course image (JPG, PNG or WEBP, maximum 2 MB)</label>

        <input id="file" name="file" type="file"
               accept="image/jpeg,image/png,image/webp">

        <div class="form-actions">

            <button type="submit">Add Course</button>

            <a class="cancel-link" href="index.php">Cancel</a>

        </div>

    </form>

</main>

<footer>
    <h2>Bic learning platform</h2>
</footer>

</body>
</html>