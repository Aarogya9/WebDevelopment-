<?php
  // Part 5: Load functions once (second call tests that require_once prevents errors)
  require_once 'functions.php';
  require_once 'functions.php';

  // Part 2: Course data array
  $featuredCourses = [
    [
      "title" => "HTML Basics",
      "description" => "Learn webpage structure and semantic tags.",
      "image" => "sample.jpg",
      "alt" => "HTML code and webpage structure on a screen",
      "link" => "#media",
      "linkText" => "Start Learning",
      "category" => [
        "Level" => "Beginner",
        "Length" => "4 weeks"
      ]
    ],
    [
      "title" => "CSS Layouts",
      "description" => "Style pages using Flexbox and CSS Grid.",
      "image" => "sample.jpg",
      "alt" => "Responsive CSS grid and flexbox layout diagram",
      "link" => "#path",
      "linkText" => "View Guide",
      "category" => [
        "Level" => "Intermediate",
        "Length" => "6 weeks"
      ]
    ],
    [
      "title" => "PHP Fundamentals",
      "description" => "Build dynamic web pages using arrays and loops.",
      "image" => "sample.jpg",
      "alt" => "PHP server-side script running in a code editor",
      "link" => "#courses",
      "linkText" => "Explore Module",
      "category" => [
        "Level" => "Beginner",
        "Length" => "1 week"
      ]
    ]
  ];

  // Part 4: Call functions from functions.php
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header -->
  <header>
    <div>
      <h1>EduHub</h1>
      <p>Simple Online Learning</p>
    </div>
    <p>Academic Year 2026</p>
  </header>

  <!-- Navigation -->
  <nav>
    <ul>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner-courses">Beginner Courses</a></li>
      <li><a href="#glance">At a Glance</a></li>
      <li><a href="#path">Study Path</a></li>
      <li><a href="#media">Lectures</a></li>
      <li><a href="#sidebar">Resources</a></li>
    </ul>
  </nav>

  <!-- Main + Sidebar Grid -->
  <div class="container">

    <main>
      <!-- Part 2: All courses loop -->
      <section id="courses">
        <h2>Courses</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <span>
                <?= htmlspecialchars($course["category"]["Level"]) ?> | <?= formatDuration((int) $course["category"]["Length"]) ?>
              </span>
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <a href="<?= htmlspecialchars($course["link"]) ?>"><?= htmlspecialchars($course["linkText"]) ?></a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Part 3.1 & 4: Beginner courses loop -->
      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <span>
                <?= htmlspecialchars($course["category"]["Level"]) ?> | <?= formatDuration((int) $course["category"]["Length"]) ?>
              </span>
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <a href="<?= htmlspecialchars($course["link"]) ?>"><?= htmlspecialchars($course["linkText"]) ?></a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Part 3.2, 3.3 & 4: Summaries and total weeks -->
      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <!-- Learning Steps -->
      <section id="path">
        <h2>Learning Steps</h2>
        <figure>
          <img src="sample.jpg" alt="Student studying web development at a desk">
          <figcaption>Figure 1: Structured daily study approach for web development.</figcaption>
        </figure>
      </section>

      <!-- Video & Audio -->
      <section id="media">
        <h2>Video &amp; Audio</h2>
        <div class="media-grid">
          <div class="box full">
            <h3>Intro Video</h3>
            <video controls>
              <source src="lesson.mp4" type="video/mp4">
              Your browser does not support video.
            </video>
          </div>

          <div class="box">
            <h3>Study Tips Audio</h3>
            <audio controls>
              <source src="tips.mp3" type="audio/mpeg">
              Your browser does not support audio.
            </audio>
          </div>

          <div class="box">
            <h3>Quick Notes</h3>
            <ul>
              <li>Use semantic HTML tags</li>
              <li>Keep CSS clean and simple</li>
            </ul>
          </div>
        </div>
      </section>
    </main>

    <!-- Sidebar -->
    <aside id="sidebar">
      <h2>Notices</h2>
      <ul>
        <li>Monday: HTML Quiz</li>
        <li>Wednesday: CSS Lab</li>
      </ul>

      <h2>Links</h2>
      <ul>
        <li><a href="#courses">Course List</a></li>
        <li><a href="#media">Lecture Notes</a></li>
      </ul>
    </aside>

  </div>

  <!-- Footer -->
  <footer>
    <div>
      <h3>EduHub</h3>
      <p>Learn web development step by step.</p>
    </div>
    <div>
      <h3>Navigation</h3>
      <a href="#courses">Courses</a> |
      <a href="#path">Study Path</a>
    </div>
    <p class="copy">&copy; 2026 EduHub</p>
  </footer>

</body>
</html>