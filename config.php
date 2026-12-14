<?php

$conn = new mysqli("localhost","root","12345","cse_department");

if($conn->connect_error){
    die("Connection Failed");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>