<?php

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


// Format weeks
function formatDuration($weeks) {
    return $weeks == 1 ? "1 week" : $weeks . " weeks";
}


// Get courses by level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        function($course) use ($level) {
            return $course["category"]["Level"] === $level;
        }
    );
}


// Get course summaries
function getCourseSummaries($courses) {
    return array_map(
        function($course) {
            return $course["title"] . " (" . $course["category"]["Length"] . ")";
        },
        $courses
    );
}


// Calculate total weeks
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        function($total, $course) {
            return $total + (int)$course["category"]["Length"];
        },
        0
    );
}


// Upload course image
function uploadCourseImage(&$errors) {

    if (!isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Image upload failed.";
        return null;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = "Image must be less than 2 MB.";
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        $errors[] = "Only JPG, PNG and WEBP images are allowed.";
        return null;
    }

    $folder = __DIR__ . '/uploads/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        $errors[] = "Could not save the uploaded image.";
        return null;
    }

    return 'uploads/' . $filename;
}


// Remove course image
function removeCourseImage($image) {

    if (!$image) {
        return;
    }

    $folder = realpath(__DIR__ . '/uploads');

    if ($folder === false) {
        return;
    }

    $path = realpath(__DIR__ . '/' . $image);

    if (
        $path !== false &&
        strpos($path, $folder . DIRECTORY_SEPARATOR) === 0 &&
        is_file($path)
    ) {
        unlink($path);
    }
}