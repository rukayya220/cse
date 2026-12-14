<?php
$conn = mysqli_connect("localhost","root","12345","cse_department");

if(!$conn){
    die("Database Connection Failed");
}

if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CSE Department</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="#">
    <img src="img/Untitled-1.png" alt="CSE Logo" class="logo">
    <span class="dept-name">Computer Science & Engineering</span>
</a>

<button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php#about">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="no_tice.php">Notice</a>
</li>

<li class="nav-item">
<a class="nav-link" href="index.php#projects">Projects</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="gallery.php">Gallery</a>
</li>

<li class="nav-item">
<a class="nav-link" href="Result.php">Result</a>
</li>

<li class="nav-item">
<a class="nav-link" href="index.php#contact">Contact</a>
</li>

</ul>

</div>

</div>

</nav>

<section class="hero">

<div>

<h1>Computer Science & Engineering</h1>

<p class="lead">Learn • Code • Innovate • Create</p>

<a href="#about" class="btn btn-warning btn-lg">Explore Department</a>

</div>

</section>

<!-- Principal Message Section -->
<section class="principal-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- Principal Image -->
            <div class="col-lg-4 text-center mb-4 mb-lg-0">

    <img src="img/WhatsApp-Image-2026-01-21-at-11.12.14-AM.jpeg"
         class="principal-img"
         alt="Principal">

    <div class="principal-name">
        <h4>S M Akter Uddin Chowdhury</h4>
        <span>Principal (01711315171)</span>
    </div>

</div>

            <!-- Message -->
            <div class="col-lg-8">
                <h2 class="principal-heading">MESSAGE FROM PRINCIPAL</h2>

                <p>
                    Welcome to the Department of Computer Science and Engineering.
                    Our department is committed to providing quality education,
                    modern laboratories, and practical learning opportunities that
                    prepare students for successful careers in technology.
                </p>

                <p>
                    We believe that education is the key to innovation and
                    leadership. Our experienced faculty members guide students to
                    develop creativity, technical skills, and ethical values for
                    building a better future.
                </p>

                <p>
                    I warmly welcome all students to our department and wish them
                    success in their academic journey.
                </p>

                
            </div>

        </div>
    </div>
</section>
<!-- Mission & Vision Section -->

<section class="mission-vision">

<div class="container">

<h2 class="section-title">Mission & Vision</h2>

<div class="row">

<div class="col-lg-6 mb-4">

<div class="mv-card">

<div class="icon">🎯</div>

<h3>Our Mission</h3>

<p>
To provide quality education in Computer Science and Engineering through
modern teaching methods, practical laboratory work, research, innovation,
and industry-oriented learning. We aim to develop skilled graduates with
strong ethical values who can contribute to society and the technology industry.
</p>

</div>

</div>

<div class="col-lg-6 mb-4">

<div class="mv-card">

<div class="icon">👁️</div>

<h3>Our Vision</h3>

<p>
To become a leading Computer Science and Engineering department by producing
competent professionals, promoting innovation, encouraging research, and
preparing students to meet national and global technological challenges.
</p>

</div>

</div>

</div>

</div>

</section>



<div class="container">

<h2 class="section-title" id="about">About Department</h2>

<div class="about-card">

    <h3>Department of Computer Science & Engineering</h3>

    <p>
        The Department of Computer Science and Engineering (CSE) is dedicated to
        providing quality education in programming, software development,
        networking, database management, and emerging technologies.
    </p>

    <p>
        Our department focuses on practical learning through laboratory classes,
        academic projects, seminars, and co-curricular activities to help
        students build technical skills and prepare for future careers.
    </p>

</div>


<h2 class="section-title text-center mb-4" id="faculty">
    Faculty Members
</h2>

<div class="row g-4">

    <!-- Teacher 1 -->
    <div class="col-md-4">
        <div class="card p-3 text-center faculty-card"
             data-bs-toggle="modal"
             data-bs-target="#teacher1">

            <img src="img/sir.jpg"
                 class="rounded-circle mx-auto"
                 width="150" height="150"
                 style="object-fit:cover;">

            <h4 class="mt-3">Mr. Kalam Azad</h4>
            <p>Head of Department</p>

            <small class="text-primary">Click to View Details</small>
        </div>
    </div>

    <!-- Teacher 2 -->
    <div class="col-md-4">
        <div class="card p-3 text-center faculty-card"
             data-bs-toggle="modal"
             data-bs-target="#teacher2">

            <img src="https://via.placeholder.com/150"
                 class="rounded-circle mx-auto"
                 width="150" height="150"
                 style="object-fit:cover;">

            <h4 class="mt-3">Prosenjit Dhor</h4>
            <p>Assistant Professor</p>

            <small class="text-primary">Click to View Details</small>
        </div>
    </div>

    <!-- Teacher 3 -->
    <div class="col-md-4">
        <div class="card p-3 text-center faculty-card"
             data-bs-toggle="modal"
             data-bs-target="#teacher3">

            <img src="https://via.placeholder.com/150"
                 class="rounded-circle mx-auto"
                 width="150" height="150"
                 style="object-fit:cover;">

            <h4 class="mt-3">Mr. David Lee</h4>
            <p>Lecturer</p>

            <small class="text-primary">Click to View Details</small>
        </div>
    </div>

</div>


<!-- Teacher 1 Modal -->
<div class="modal fade" id="teacher1" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Faculty Profile</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">

                <img src="img/sir.jpg"
                     class="rounded-circle mb-3"
                     width="130" height="130"
                     style="object-fit:cover;">

                <h4>Mr. Kalam Azad</h4>
                <p class="text-primary">Head of Department</p>

                <hr>

                <p><strong>Department:</strong> Computer Science & Engineering</p>
                <p><strong>Qualification:</strong> M.Sc. in Computer Science</p>
                <p><strong>Experience:</strong> 15+ Years</p>
                <p><strong>Email:</strong> kalam@example.com</p>

                <p>
                    Experienced faculty member interested in
                    computer science education and research.
                </p>

            </div>

        </div>
    </div>
</div>


<!-- Teacher 2 Modal -->
<div class="modal fade" id="teacher2" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Faculty Profile</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">

                <img src="https://via.placeholder.com/150"
                     class="rounded-circle mb-3"
                     width="130" height="130"
                     style="object-fit:cover;">

                <h4>Prosenjit Dhor</h4>
                <p class="text-primary">Assistant Professor</p>

                <hr>

                <p><strong>Department:</strong> Computer Science & Engineering</p>
                <p><strong>Qualification:</strong> M.Sc. in Computer Science</p>
                <p><strong>Experience:</strong> 10+ Years</p>
                <p><strong>Email:</strong> prosenjit@example.com</p>

                <p>
                    Dedicated educator interested in software
                    development and database systems.
                </p>

            </div>

        </div>
    </div>
</div>


<!-- Teacher 3 Modal -->
<div class="modal fade" id="teacher3" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Faculty Profile</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">

                <img src="https://via.placeholder.com/150"
                     class="rounded-circle mb-3"
                     width="130" height="130"
                     style="object-fit:cover;">

                <h4>Mr. David Lee</h4>
                <p class="text-primary">Lecturer</p>

                <hr>

                <p><strong>Department:</strong> Computer Science & Engineering</p>
                <p><strong>Qualification:</strong> B.Sc. in Computer Science</p>
                <p><strong>Experience:</strong> 5+ Years</p>
                <p><strong>Email:</strong> david@example.com</p>

                <p>
                    Passionate about teaching programming,
                    web development and computer science.
                </p>

            </div>

        </div>
    </div>
</div>


<h2 class="section-title" id="projects">Student Projects</h2>

<div class="row">

<div class="col-md-4">
<div class="card p-3">
    <a class="project-link" href="Bookstore/index.html"><h4>Online Marketplace System</h4></a>
<p>Built with HTML, CSS & JavaScript</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Hospital Management</h4>
<p>Database Project using MySQL</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Online Quiz System</h4>
<p>Responsive Web Application</p>
</div>
</div>

</div>



<h2 class="section-title" id="contact">Contact Us</h2>

<form>

<input class="form-control mb-3" placeholder="Your Name">

<input class="form-control mb-3" placeholder="Email">

<textarea class="form-control mb-3" rows="5" placeholder="Message"></textarea>

<button class="btn btn-primary">Send Message</button>

</form>

</div>

<footer>

<h5>CSE Department</h5>

<p>Email: cse@college.edu</p>

<p>Phone: +880 123456789</p>

<p>© 2026 All Rights Reserved</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>