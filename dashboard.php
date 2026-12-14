<?php
include "auth.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    overflow-x:hidden;
    background:#f4f6f9;
}

.sidebar{
    position: fixed;
    left: 0;
    top: 0;
    width: 260px;
    height: 100vh;
    background: #0d6efd;
    color: white;

    overflow-y: auto;      /* Sidebar Scroll */
    overflow-x: hidden;

    scrollbar-width: thin; /* Firefox */
}

.sidebar h3{
    padding:20px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px 20px;
    transition:.3s;
}

.sidebar a:hover{
    background:white;
    color:#0d6efd;
}

.content{
    margin-left:250px;
}

.topbar{
    background:white;
    padding:15px 25px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card{
    border:none;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>CSE ADMIN</h3>

<a href="#"><i class="fa fa-home"></i> Dashboard</a>

<a href="teacher_login.php"><i class="fa fa-graduation-cap"></i> Result</a>

<a href="teacher_manage.php"><i class="fa-solid fa-chalkboard-user"></i> Teacher Management</a>

<a href="notice.php"><i class="fa fa-bullhorn"></i> Notice</a>

<a href="gallery.php"><i class="fa fa-images"></i> Gallery</a>

<a href="contact_messages.php"><i class="fa fa-envelope"></i> Contact Messages</a>

<a href="index.php" target="_blank"><i class="fa fa-desktop"></i> View Website</a>

<a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>

</div>

<div class="content">

<div class="topbar d-flex justify-content-between">

<h4>Welcome, <?php echo $_SESSION['admin']; ?></h4>

<a href="logout.php" class="btn btn-danger">Logout</a>

</div>

<div class="container-fluid mt-4">

<div class="row">

<div class="col-md-3">

<div class="card p-4 text-center">

<h2>5</h2>

<h5>Faculty</h5>

</div>

</div>
<!-- notice -->
<?php
$notice_count = 0;

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM notice");

if($result){
    $row = mysqli_fetch_assoc($result);
    $notice_count = $row['total'];
}
?>
<div class="col-md-3">

    <div class="card p-4 text-center">

        <h2><?php echo $notice_count; ?></h2>

        <h5>Notices</h5>

    </div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h2>10</h2>

<h5>Projects</h5>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h2>20</h2>

<h5>Gallery</h5>

</div>

</div>

</div>

<div class="card mt-4 p-4">

<h3>Admin Dashboard</h3>

<p>Select any option from the left sidebar to edit your website.</p>

</div>

</div>

</div>

</body>
</html>