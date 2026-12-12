<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
	[
		"title" => "Programming",
		"description" => "Learn basic programming and coding.",
		"image" => "images/programming.jpg",
		"alt" => "programming",
		"category" => [
			"Level" => "Beginner",
			"Length" => "6 weeks"
		]
	],
	[
		"title" => "Computer Science",
		"description" => "Learn about computers and technology.",
		"image" => "images/computer.jpg",
		"alt" => "computer",
		"category" => [
			"Level" => "Beginner",
			"Length" => "4 weeks"
		]
	],
	[
		"title" => "Database",
		"description" => "Learn how to store and manage data.",
		"image" => "images/database.jpg",
		"alt" => "database",
		"category" => [
			"Level" => "Intermediate",
			"Length" => "5 weeks"
		]
	]
];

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
				<p>This is a learning platform where students can find study materials, tutorials and useful resources.</p>

				<figure>
					<img src="images/student.jpg" alt="student studying">
					<figcaption>Learning is the key to success.</figcaption>
				</figure>
			</section>

			<section id="about">
				<h2>About Us</h2>
				<p>Bic learning platform helps students learn new things and improve their knowledge and skills.</p>
				<p>Students can use different resources to learn programming, computer science and other subjects.</p>
			</section>

			<section id="courses">
				<h2>Courses</h2>

				<div class="courses">
					<?php foreach ($featuredCourses as $course): ?>
						<article>
							<h3><?= $course["title"] ?></h3>
							<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
							<p><?= $course["description"] ?></p>
							<span><?= $course["category"]["Level"] ?> - <?= $course["category"]["Length"] ?></span>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section>
				<h2>Beginner Courses</h2>

				<div class="courses">
					<?php foreach ($beginnerCourses as $course): ?>
						<article>
							<h3><?= $course["title"] ?></h3>
							<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
							<p><?= $course["description"] ?></p>
							<span><?= $course["category"]["Level"] ?> - <?= $course["category"]["Length"] ?></span>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section>
				<h2>Course at a glance</h2>

				<ul>
					<?php foreach ($courseSummaries as $summary): ?>
						<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>

				<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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
