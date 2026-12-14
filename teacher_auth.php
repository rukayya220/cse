<?php
include "config.php";

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}