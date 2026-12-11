<?php
require_once "functions.php";
require_once "functions.php";




$featuredCourses = [
    [
        "title" => "HTML & CSS Fundamentals",
        "description" => "Learn how to build and style beautiful websites.",
        "image" => "https://placehold.co/400x220/163b65/ffffff?text=HTML+%26+CSS",
        "alt" => "HTML and CSS course illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "JavaScript Basics",
        "description" => "Understand programming and interactive websites.",
        "image" => "https://placehold.co/400x220/24578b/ffffff?text=JavaScript",
        "alt" => "JavaScript course illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "PHP Development",
        "description" => "Learn server-side programming using PHP.",
        "image" => "https://placehold.co/400x220/163b65/ffffff?text=PHP",
        "alt" => "PHP course illustration",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];



$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub Courses</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>LearnHub</h1>
    <p>Your Gateway to Knowledge</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#about">About</a>
</nav>

<main id="home">
    <section>
        <h2>Featured Courses</h2>

        <div class="course-container">

          
                


<?php foreach ($featuredCourses as $course): ?>

                <article class="course-card">

                    <img
                        src="<?= $course["image"] ?>"
                        alt="<?= $course["alt"] ?>"
                    >

                    <h3><?= $course["title"] ?></h3>

                    <p><?= $course["description"] ?></p>

                    <span>
                        <?= $course["category"]["Level"] ?>
                    </span>

                </article>

            <?php endforeach; ?>

        </div>
    </section>

<section>
    <h2>Beginner Courses</h2>

    <div class="course-container">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="course-card">

                <img
                    src="<?= $course["image"] ?>"
                    alt="<?= $course["alt"] ?>"
                >

                <h3><?= $course["title"] ?></h3>

                <p><?= $course["description"] ?></p>

                <span>
                    <?= $course["category"]["Level"] ?>
                </span>

            </article>

        <?php endforeach; ?>

    </div>
</section>

<section class="course-summary">

    <h2>Course at a Glance</h2>

    <ul>
        <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
        <?php endforeach; ?>
    </ul>

</section>

<section class="study-total">

    <h2>Total Study Time</h2>

    <p>
        Total study time:
        <strong><?= formatDuration($totalWeeks) ?></strong>
    </p>

</section>

</main>

<footer>
    <p>&copy; 2026 LearnHub. All rights reserved.</p>
</footer>

</body>
</html>