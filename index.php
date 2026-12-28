
<?php

require_once 'connect.php';
require_once 'functions.php';

// Fetch courses from database
$stmt = $pdo->query("SELECT * FROM courses ORDER BY course_id DESC");
$dbCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Course images
$courseImages = [

    "Web Development" =>
    "https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1674",

    "UI/UX Design" =>
    "https://images.unsplash.com/photo-1655213675468-19558613ff75?q=80&w=2070",

    "Computer Science" =>
    "https://plus.unsplash.com/premium_photo-1661877737564-3dfd7282efcb?q=80&w=2100"

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Learning Nepal - EduNep</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Header -->
    <header>

        <div class="logo">

            <h1>EduNep</h1>
            <p>Student Learning Nepal</p>

        </div>

        <nav>

            <ul>

                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#tutorials">Tutorials</a></li>
                <li><a href="#about">About</a></li>

            </ul>

        </nav>

    </header>


    <main id="home">

        <div class="content">

            <!-- Welcome Section -->
            <section class="hero">

                <h2>Learn Something New Every Day</h2>

                <p>
                    Explore educational resources, tutorials and
                    study materials to improve your knowledge and skills.
                </p>

                <a href="#courses" class="btn">
                    Explore Courses
                </a>

            </section>


            <!-- Popular Courses -->
            <section id="courses">

                <h2>Popular Courses</h2>

                <!-- Add Course Button -->
                <a href="add.php" class="btn add-btn">
                    + Add New Course
                </a>

                <div class="course-grid">

                    <?php if (!empty($dbCourses)): ?>

                        <?php foreach ($dbCourses as $course): ?>

                            <article class="course-card">

                                <!-- Course Image -->
                                <img
                                    src="<?php echo htmlspecialchars(
                                        $courseImages[$course['course_name']]
                                        ?? 'https://placehold.co/600x400?text=Course+Image'
                                    ); ?>"
                                    alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                                    class="course-img">

                                <!-- Course Name -->
                                <h3>
                                    <?php echo htmlspecialchars($course['course_name']); ?>
                                </h3>

                                <!-- Course Description -->
                                <p>
                                    <?php echo htmlspecialchars($course['description'] ?? ''); ?>
                                </p>

                                <!-- Edit and Delete -->
                                <div class="course-actions">

                                    <a
                                        href="edit.php?id=<?php echo (int)$course['course_id']; ?>"
                                        class="btn edit-btn">

                                        Edit

                                    </a>

                                    <a
                                        href="delete.php?id=<?php echo (int)$course['course_id']; ?>"
                                        class="btn delete-btn">

                                        Delete

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>
                            No courses available.
                            Please add a new course.
                        </p>

                    <?php endif; ?>

                </div>

            </section>


            <!-- Learning Resources -->
            <section id="resources">

                <h2>Learning Resources</h2>

                <article class="resource">

                    <h3>HTML Study Notes</h3>

                    <p>
                        Learn the basic structure of HTML webpages.
                    </p>

                    <a href="https://developer.mozilla.org/en-US/docs/Web/HTML">
                        Read HTML Documentation
                    </a>

                </article>


                <article class="resource">

                    <h3>CSS Study Notes</h3>

                    <p>
                        Learn website styling, layouts and responsive design.
                    </p>

                    <a href="https://developer.mozilla.org/en-US/docs/Web/CSS">
                        Read CSS Documentation
                    </a>

                </article>


                <article class="resource">

                    <h3>Programming Resources</h3>

                    <p>
                        Explore programming concepts and tutorials.
                    </p>

                    <a href="https://www.w3schools.com/">
                        Explore Tutorials
                    </a>

                </article>

            </section>


            <!-- Learning Environment -->
            <section>

                <h2>Learning Environment</h2>

                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1758270704113-9fb2ac81788f?q=80&w=2231&auto=format&fit=crop&ixlib=rb-4.1.0"
                        alt="Students studying in a learning environment">

                    <figcaption>
                        Learning together helps students grow and succeed.
                    </figcaption>

                </figure>

            </section>


            <!-- Video Tutorial -->
            <section id="tutorials">

                <h2>Video Tutorial</h2>

                <p>
                    Watch educational videos and improve your skills.
                </p>

                <video controls width="100%">

                    <source
                        src="https://media.istockphoto.com/id/2210588669/video/artificial-intelligence-technology-data-analyzing-business.mp4?s=mp4-640x640-is&k=20&c=nVfR_bsZYuIgUJyG5F63NTOvunT2xnp32Gdp-9-Xgco="
                        type="video/mp4">

                    Your browser does not support video.

                </video>

            </section>


            <!-- Audio Learning -->
            <section>

                <h2>Audio Learning</h2>

                <p>
                    Listen to educational audio lessons.
                </p>

                <audio controls>

                    <source
                        src="universfield-calm-piano-background-352250.mp3"
                        type="audio/mpeg">

                    Your browser does not support audio.

                </audio>

            </section>

        </div>


        <!-- Sidebar -->
        <aside>

            <div class="sidebar-box">

                <h2>Study Tips</h2>

                <ol>

                    <li>Study regularly.</li>
                    <li>Practice coding daily.</li>
                    <li>Take short breaks.</li>
                    <li>Revise your notes.</li>

                </ol>

            </div>


            <div class="sidebar-box">

                <h2>Useful Websites</h2>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/">
                            MDN
                        </a>
                    </li>

                    <li>
                        <a href="https://www.freecodecamp.org/">
                            freeCodeCamp
                        </a>
                    </li>

                </ul>

            </div>

        </aside>

    </main>


    <!-- About -->
    <section id="about" class="about">

        <h2>About EduNep</h2>

        <p>
            EduNep is a student learning platform designed to provide
            useful academic resources, tutorials and educational materials
            in one place.
        </p>

    </section>


    <!-- Footer -->
    <footer>

        <h2>EduNep</h2>

        <p>&copy; 2026 EduNep. All Rights Reserved.</p>

        <p>Designed for Students | Student Learning Nepal</p>

    </footer>

</body>

</html>
