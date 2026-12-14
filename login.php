<?php

include "config.php";

if(isset($_POST['login'])){

$username=$_POST['username'];

$password=$_POST['password'];

$result=$conn->query("SELECT * FROM admins WHERE username='$username'");

if($result->num_rows>0){

$row=$result->fetch_assoc();

if(password_verify($password,$row['password'])){

$_SESSION['admin']=$row['username'];

header("Location: dashboard.php");

}else{

echo "Wrong Password";

}

}else{

echo "User Not Found";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header text-center">

<h3>Admin Login</h3>

</div>

<div class="card-body">

<form method="POST">

<input type="text" class="form-control mb-3" placeholder="Username" name="username">

<input type="password" class="form-control mb-3" placeholder="Password" name="password">

<button class="btn btn-primary w-100" name="login">

Login

</button>

</form>

<br>

<a href="signup.php">

Create Account

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>