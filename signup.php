<?php
include "config.php";

if(isset($_POST['signup'])){

$name=$_POST['name'];
$username=$_POST['username'];
$email=$_POST['email'];

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="INSERT INTO admins(full_name,username,email,password)
VALUES('$name','$username','$email','$password')";

if($conn->query($sql)){
header("Location: login.php");
}else{
echo "Registration Failed";
}

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Admin Signup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header text-center">

<h3>Create Admin Account</h3>

</div>

<div class="card-body">

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-success w-100" name="signup">

Sign Up

</button>

</form>

<br>

<a href="login.php">Already have account?</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>