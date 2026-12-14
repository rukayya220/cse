
<?php
include "config.php";

// Escape output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Format Semester (1st, 2nd, 3rd, 4th...)
function formatSemester($semester) {
    $semester = (int)$semester;

    if ($semester % 100 >= 11 && $semester % 100 <= 13) {
        $suffix = "th";
    } else {
        switch ($semester % 10) {
            case 1: $suffix = "st"; break;
            case 2: $suffix = "nd"; break;
            case 3: $suffix = "rd"; break;
            default: $suffix = "th";
        }
    }

    return $semester . $suffix . " Semester";
}

$results = [];
$message = "";

$roll = trim($_GET['roll'] ?? '');
$semester = trim($_GET['semester'] ?? '');
$year = trim($_GET['year'] ?? '');

$searched = isset($_GET['search_result']);


// SEARCH RESULT
if ($searched) {

    if (
        $roll === '' ||
        !ctype_digit($semester) ||
        (int)$semester < 1 ||
        (int)$semester > 8 ||
        !ctype_digit($year) ||
        (int)$year < 2000 ||
        (int)$year > 2100
    ) {

        $message = "Please enter valid Roll, Semester and Exam Year.";

    } else {

        // Collect all teachers' submitted marks
        $stmt = $conn->prepare("
            SELECT student_name, roll, semester, subject, exam_year, marks
            FROM incourse_results
            WHERE roll = ?
            AND semester = ?
            AND exam_year = ?
            ORDER BY subject ASC
        ");

        if (!$stmt) {
            die("Database query failed: " . $conn->error);
        }

        $stmt->bind_param("sss", $roll, $semester, $year);
        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }

        $stmt->close();

        if (count($results) === 0) {
            $message = "No result found. Please check your Roll, Semester and Exam Year.";
        }
    }
}


// CALCULATE TOTAL MARKS
$totalMarks = 0;
$totalSubjects = count($results);
$studentName = "";

foreach ($results as $row) {

    $totalMarks += (float)$row['marks'];

    if ($studentName === '') {
        $studentName = $row['student_name'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Student Result | CSE Department</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
      rel="stylesheet">


<style>

/* BODY */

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

.navbar-toggler {
    border: 1px solid white;
}

.navbar-toggler-icon {
    filter: brightness(0) invert(1);
}


/* HEADER */



.heading {
    background: transparent;
    color: #000000;
    padding: 25px;
    text-align: center;
}

.heading h2,
.heading h4,
.heading p {
    color: #000000;
}

.heading h2 {
    font-weight: bold;
}


/* SEARCH AND RESULT CARD */

.search-card,
.result-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
}

.form-control,
.form-select {
    padding: 11px;
}

.result-title {
    color: #0d47a1;
    font-weight: bold;
}


/* RESPONSIVE */

@media (max-width: 991px) {

    .navbar-nav {
        padding-top: 15px;
    }

    .navbar .nav-link {
        margin-left: 0;
        padding: 10px;
    }

}

@media (max-width: 768px) {

    .search-card,
    .result-card {
        padding: 18px;
    }

    .logo {
        width: 55px;
        height: 55px;
    }

    .dept-name {
        font-size: 15px;
    }

    .heading h2 {
        font-size: 24px;
    }

}

</style>

</head>


<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center"
           href="index.php">

            <img src="img/Untitled-1.png"
                 alt="CSE Logo"
                 class="logo">

            <span class="dept-name">
                Computer Science & Engineering
            </span>

        </a>


        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#about">
                        About
                    </a>
                </li>


             


                <li class="nav-item">
                    <a class="nav-link"
                       href="no_tice.php">
                        Notice
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#projects">
                        Projects
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#gallery">
                        Gallery
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link active"
                       href="Result.php">
                        Result
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link"
                       href="index.php#contact">
                        Contact
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- ================= HEADER ================= -->

<div class="heading">

    <h2>
        <i class="fa-solid fa-graduation-cap"></i>
        CSE Department
    </h2>

    <h4>In-course Examination Result</h4>

    <p class="mb-0">
        Check Your Semester Result
    </p>

</div>



<div class="container py-5">


    <!-- ================= SEARCH FORM ================= -->

    <div class="search-card mb-4">

        <h4 class="text-primary mb-4">

            <i class="fa-solid fa-magnifying-glass"></i>
            Search Your Result

        </h4>


        <form method="GET" action="Result.php">

            <div class="row">


                <!-- ROLL -->

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Student Roll
                    </label>

                    <input type="text"
                           name="roll"
                           class="form-control"
                           placeholder="Enter Your Roll"
                           value="<?= e($roll) ?>"
                           required>

                </div>



                <!-- SEMESTER -->

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Select Semester
                    </label>

                    <select name="semester"
                            class="form-select"
                            required>

                        <option value="">
                            Choose Semester
                        </option>

                        <?php for ($i = 1; $i <= 8; $i++): ?>

                            <option value="<?= $i ?>"
                                <?= $semester === (string)$i ? 'selected' : '' ?>>

                                <?= e(formatSemester($i)) ?>

                            </option>

                        <?php endfor; ?>

                    </select>

                </div>



                <!-- EXAM YEAR -->

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Exam Year
                    </label>

                    <input type="number"
                           name="year"
                           class="form-control"
                           placeholder="Example: 2026"
                           min="2000"
                           max="2100"
                           value="<?= e($year) ?>"
                           required>

                </div>

            </div>



            <button type="submit"
                    name="search_result"
                    value="1"
                    class="btn btn-primary">

                <i class="fa-solid fa-search"></i>
                Search Result

            </button>

        </form>

    </div>



    <!-- ================= ERROR MESSAGE ================= -->

    <?php if ($message !== ''): ?>

        <div class="alert alert-warning text-center">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?= e($message) ?>

        </div>

    <?php endif; ?>




    <!-- ================= FULL RESULT ================= -->

    <?php if (count($results) > 0): ?>

        <div class="result-card">


            <!-- RESULT HEADING -->

            <div class="text-center mb-4">

                <h3 class="result-title">
                    CSE Department
                </h3>

                <h5>
                    In-course Examination Result
                </h5>

                <span class="badge bg-primary">
                    <?= e($year) ?> Examination
                </span>

            </div>


            <hr>



            <!-- STUDENT INFORMATION -->

            <div class="row mb-4">

                <div class="col-md-6 mb-2">

                    <strong>Student Name:</strong>
                    <?= e($studentName) ?>

                </div>


                <div class="col-md-6 mb-2">

                    <strong>Roll:</strong>
                    <?= e($roll) ?>

                </div>


                <div class="col-md-6 mb-2">

                    <strong>Semester:</strong>
                    <?= e(formatSemester($semester)) ?>

                </div>


                <div class="col-md-6 mb-2">

                    <strong>Exam Year:</strong>
                    <?= e($year) ?>

                </div>

            </div>




            <!-- SUBJECT WISE MARKS -->

            <h5 class="mb-3 fw-bold text-dark">

                Subject-wise Marks

            </h5>



            <div class="table-responsive">

                <table class="table table-bordered table-striped text-center align-middle">


                    <thead class="table-primary">

                        <tr>

                            <th>SL</th>
                            <th>Subject Name</th>
                            <th>Full Marks</th>
                            <th>Obtained Marks</th>

                        </tr>

                    </thead>



                    <tbody>

                        <?php

                        $sl = 1;

                        foreach ($results as $row):

                        ?>

                            <tr>

                                <td>
                                    <?= $sl++ ?>
                                </td>


                                <td>
                                    <?= e($row['subject']) ?>
                                </td>


                                <td>
                                    40
                                </td>


                                <td class="fw-bold">
                                    <?= e(number_format((float)$row['marks'], 2)) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>



                    <!-- TOTAL -->

                    <tfoot class="table-light">

                        <tr>

                            <th colspan="2">
                                Total
                            </th>


                            <th>
                                <?= $totalSubjects * 40 ?>
                            </th>


                            <th class="text-primary">
                                <?= e(number_format($totalMarks, 2)) ?>
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>




            <!-- INFORMATION -->

            <div class="alert alert-info mt-3">

                <i class="fa-solid fa-circle-info"></i>

                This result contains the marks submitted by teachers
                for the selected semester and examination year.

            </div>




            <!-- SEARCH AGAIN BUTTON -->

            <div class="d-flex gap-2 flex-wrap">

                <a href="Result.php" class="btn btn-secondary">

                    <i class="fa-solid fa-arrow-left"></i>
                    Search Again

                </a>

            </div>


        </div>

    <?php endif; ?>


</div>



<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
