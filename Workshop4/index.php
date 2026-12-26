<?php

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$sql = "SELECT course.*, level.level_name
        FROM course
        JOIN level ON course.level_id = level.level_id
        ORDER BY course.course_id DESC";

$stmt = $pdo->query($sql);
$databaseCourses = $stmt->fetchAll();

$featuredCourses = array_map(function($course) {
    return [
        "id" => $course["course_id"],
        "title" => $course["title"],
        "description" => $course["description"],
        "image" => $course["Image"],
        "alt" => $course["title"],
        "category" => [
            "Level" => $course["level_name"],
            "Length" => $course["length_weeks"] . " weeks"
        ]
    ];
}, $databaseCourses);

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bic learning platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Bic learning platform</h1>
    <p>your place for learning resources</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#courses">Courses</a>
    <a href="#media">Media</a>
</nav>

<div class="container">

<main>

    <section id="home">
        <h2>Welcome to Bic learning platform</h2>

        <p>
            This is a learning platform where students can find
            study materials, tutorials and useful resources.
        </p>

        <figure>
            <img src="images/student.jpg" alt="student studying">
            <figcaption>Learning is the key to success.</figcaption>
        </figure>
    </section>


    <section id="about">
        <h2>About Us</h2>

        <p>
            Bic learning platform helps students learn new things
            and improve their knowledge and skills.
        </p>

        <p>
            Students can use different resources to learn programming,
            computer science and other subjects.
        </p>
    </section>


    <section id="courses">

        <h2>Courses</h2>

        <p>
            <a href="add.php">Add New Course</a>
        </p>

        <div class="courses">

            <?php foreach ($featuredCourses as $course): ?>

                <article>

                    <h3><?= e($course["title"]) ?></h3>

                    <?php if (!empty($course["image"])): ?>
                        <img src="<?= e($course["image"]) ?>"
                             alt="<?= e($course["alt"]) ?>">
                    <?php endif; ?>

                    <p><?= e($course["description"]) ?></p>

                    <span>
                        <?= e($course["category"]["Level"]) ?>
                        -
                        <?= e($course["category"]["Length"]) ?>
                    </span>

                    <p>
                        <a href="edit.php?id=<?= (int)$course["id"] ?>">Edit</a>

                        |

                        <a href="delete.php?id=<?= (int)$course["id"] ?>">Delete</a>
                    </p>

                </article>

            <?php endforeach; ?>

            <?php if (empty($featuredCourses)): ?>
                <p>No courses available. Add your first course!</p>
            <?php endif; ?>

        </div>

    </section>


    <section>

        <h2>Beginner Courses</h2>

        <div class="courses">

            <?php foreach ($beginnerCourses as $course): ?>

                <article>

                    <h3><?= e($course["title"]) ?></h3>

                    <?php if (!empty($course["image"])): ?>
                        <img src="<?= e($course["image"]) ?>"
                             alt="<?= e($course["alt"]) ?>">
                    <?php endif; ?>

                    <p><?= e($course["description"]) ?></p>

                    <span>
                        <?= e($course["category"]["Level"]) ?>
                        -
                        <?= e($course["category"]["Length"]) ?>
                    </span>

                </article>

            <?php endforeach; ?>

            <?php if (empty($beginnerCourses)): ?>
                <p>No beginner courses available.</p>
            <?php endif; ?>

        </div>

    </section>


    <section>

        <h2>Course at a glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= e($summary) ?></li>
            <?php endforeach; ?>
        </ul>

        <p>
            Total study time:
            <?= e(formatDuration($totalWeeks)) ?>
        </p>

    </section>


    <section id="media">

        <h2>Learning Media</h2>

        <h3>Video</h3>

        <video width="100%" controls>
            <source src="media/video.mp4" type="video/mp4">
        </video>

        <h3>Audio</h3>

        <audio controls>
            <source src="media/audio.mp3" type="audio/mpeg">
        </audio>

    </section>


    <section>

        <h2>Study Tips</h2>

        <ol>
            <li>Study every day.</li>
            <li>Practice what you learn.</li>
            <li>Take notes.</li>
            <li>Use online resources.</li>
        </ol>

    </section>

</main>


<aside>

    <h2>Announcements</h2>

    <p>New programming resources are available.</p>

    <hr>

    <h2>Quick links</h2>

    <ul>
        <li><a href="https://www.w3schools.com">W3Schools</a></li>
        <li><a href="https://www.coursera.org/">Coursera</a></li>
    </ul>

    <hr>

    <h2>Daily Quote</h2>

    <p>"Never Stop learning because life never stops teaching."</p>

</aside>

</div>


<footer>

    <h3>Bic learning platform</h3>

    <p>Email: BiclearningPlatform@gmail.com</p>

    <p>© 2026 Bic learning platform. All Rights Reserved.</p>

</footer>

</body>
</html>