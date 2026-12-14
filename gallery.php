
<?php
$conn = mysqli_connect("localhost","root","12345","cse_department");

if(!$conn){
    die("Database Connection Failed");
}

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

/* GALLERY IMAGES
   নতুন ছবি যোগ করতে নিচের তালিকায় নতুন লাইন যোগ করবে।
*/

$galleryImages = [
    [
        "image" => "img/3.jpeg",
        "title" => ""
    ],
    [
        "image" => "img/5.jpeg",
        "title" => ""
    ],
    [
        "image" => "img/6.jpeg",
        "title" => ""
    ],
    [
        "image" => "img/7.jpeg",
        "title" => ""
    ],
    [
        "image" => "img/4.jpeg",
        "title" => ""
    ],
    [
        "image" => "img/Wh.jpeg",
        "title" => ""
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gallery | CSE Department</title>

<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body {
    background: #f4f7fc;
    font-family: Arial, sans-serif;
    margin: 0;
}

/* NAVBAR */

.navbar {
    background: linear-gradient(90deg, #0b3b91, #0d47a1);
    padding: 10px 0;
}

.logo {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 12px;
}

.dept-name {
    font-size: 20px;
    font-weight: bold;
    color: white;
}

.navbar .nav-link {
    color: white;
    font-size: 17px;
    margin-left: 8px;
    transition: .3s;
}

.navbar .nav-link:hover,
.navbar .nav-link.active {
    color: #ffd54f;
}

/* GALLERY SECTION */

.gallery-section {
    padding: 65px 0;
}

.gallery-title {
    text-align: center;
    color: #0d47a1;
    font-weight: bold;
    font-size: 32px;
    margin-bottom: 12px;
}

.gallery-subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 40px;
}

/* GALLERY CARD */

.gallery-card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    background: white;
    box-shadow: 0 5px 18px rgba(0,0,0,.10);
    cursor: pointer;
    height: 280px;
    transition: .4s;
}

.gallery-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 25px rgba(0,0,0,.17);
}

.gallery-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.gallery-card:hover img {
    transform: scale(1.1);
}

/* OVERLAY */

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 35px 20px 20px;
    background: linear-gradient(transparent, rgba(0,0,0,.8));
    color: white;
    opacity: 0;
    transition: .4s;
}

.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay h5 {
    font-weight: bold;
    margin: 0;
}

.gallery-overlay i {
    font-size: 20px;
    margin-bottom: 8px;
}

/* MODAL */

.modal-content {
    background: transparent;
    border: none;
}

.modal-body {
    padding: 0;
}

.modal-body img {
    width: 100%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 10px;
}

/* FOOTER */

footer {
    background: #0b3b91;
    color: white;
    text-align: center;
    padding: 30px 15px;
    margin-top: 30px;
}

footer p {
    margin: 5px;
}

/* RESPONSIVE */

@media(max-width:768px) {

    .gallery-section {
        padding: 45px 0;
    }

    .gallery-title {
        font-size: 26px;
    }

    .gallery-card {
        height: 250px;
    }

    .logo {
        width: 55px;
        height: 55px;
    }

    .dept-name {
        font-size: 15px;
    }

    .gallery-overlay {
        opacity: 1;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="index.php">

<img src="img/Untitled-1.png"
     alt="CSE Logo"
     class="logo">

<span class="dept-name">
Computer Science & Engineering
</span>

</a>

<button class="navbar-toggler bg-light"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#menu">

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


<!-- GALLERY IMAGES -->

<section class="gallery-section">

<div class="container">

<h2 class="gallery-title">
Explore Our Gallery
</h2>

<p class="gallery-subtitle">
A collection of beautiful moments from our department
</p>

<div class="row g-4">

<?php foreach($galleryImages as $item): ?>

<div class="col-md-6 col-lg-4">

<div class="gallery-card"
     data-bs-toggle="modal"
     data-bs-target="#imageModal"
     onclick="showImage(this)">

<img src="<?php echo htmlspecialchars($item['image']); ?>"
     alt="<?php echo htmlspecialchars($item['title']); ?>"
     onerror="this.style.opacity='0.3';">

<div class="gallery-overlay">

<i class="fa-solid fa-magnifying-glass-plus"></i>

<h5>
<?php echo htmlspecialchars($item['title']); ?>
</h5>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<!-- BACK HOME BUTTON -->

<div class="text-center mt-5">

<a href="index.php" class="btn btn-primary btn-lg">

<i class="fa-solid fa-house"></i>
Back to Home

</a>

</div>

</div>

</section>


<!-- IMAGE PREVIEW MODAL -->

<div class="modal fade" id="imageModal" tabindex="-1">

<div class="modal-dialog modal-dialog-centered modal-lg">

<div class="modal-content">

<div class="modal-header border-0">

<button type="button"
        class="btn-close btn-close-white ms-auto"
        data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<img src="" id="previewImage" alt="Gallery Preview">

</div>

</div>

</div>

</div>


<!-- FOOTER -->

<footer>

<h5>CSE Department</h5>

<p>Email: cse@college.edu</p>

<p>Phone: +880 123456789</p>

<p>© 2026 All Rights Reserved</p>

</footer>


<!-- JAVASCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function showImage(element) {

    let image = element.querySelector("img");

    document.getElementById("previewImage").src = image.src;

}

</script>

</body>
</html>
