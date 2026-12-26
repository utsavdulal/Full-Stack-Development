<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName, Image
     FROM Courses
     WHERE CourseID = :id"
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit("Course not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $delete = $pdo->prepare(
        "DELETE FROM Courses WHERE CourseID = :id"
    );

    $delete->execute(['id' => $id]);

    removeCourseImage($course['Image']);

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Bic learning platform</h1>
    <nav><a href="index.php">Home / Courses</a></nav>
</header>

<main class="form-page">

    <h2>Delete Course</h2>

    <p>
        Are you sure you want to delete
        <strong><?= e($course['CourseName']) ?></strong>?
    </p>

    <form method="post" class="form-actions">

        <button type="submit" class="danger-button">
            Yes, Delete
        </button>

        <a class="cancel-link" href="index.php">Cancel</a>

    </form>

</main>

<footer>
    <h2>Bic learning platform</h2>
</footer>

</body>
</html>