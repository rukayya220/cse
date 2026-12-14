<?php
include "config.php";

// Remove teacher session
unset($_SESSION['teacher_id']);
unset($_SESSION['teacher_name']);
unset($_SESSION['teacher_subject']);
unset($_SESSION['teacher_semester']);

// Regenerate session ID
session_regenerate_id(true);

// Redirect to Teacher Login
header("Location: teacher_login.php");
exit;
?>