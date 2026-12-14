
<?php
include "teacher_auth.php";
include "config.php";

$message = "";
$error = "";

// Teacher information from session
$teacher_id = (int)$_SESSION['teacher_id'];

// Always get current assignment from database
$stmt = $conn->prepare("
    SELECT teacher_name, subject, semester
    FROM teachers
    WHERE id = ?
");

$stmt->bind_param("i", $teacher_id);
$stmt->execute();

$teacher = $stmt->get_result()->fetch_assoc();

if (!$teacher) {
    session_unset();
    session_destroy();
    header("Location: teacher_login.php");
    exit;
}

$teacher_name = $teacher['teacher_name'];
$assigned_subject = $teacher['subject'];
$assigned_semester = $teacher['semester'];

// Convert "1st Semester" to "1" for result table
$semester_number = (int)$assigned_semester;

// ADD RESULT
if (isset($_POST['add_result'])) {

    $roll = trim($_POST['roll'] ?? '');
    $name = trim($_POST['student_name'] ?? '');
    $year = trim($_POST['exam_year'] ?? '');
    $marks = $_POST['marks'] ?? '';

    if (
        $roll === '' ||
        $name === '' ||
        $year === '' ||
        $marks === '' ||
        !ctype_digit($year) ||
        !is_numeric($marks) ||
        (float)$marks < 0 ||
        (float)$marks > 100
    ) {
        $error = "Please enter valid student information and marks (0-100).";
    } else {

        // Prevent duplicate result for same student, subject, semester and year
        $check = $conn->prepare("
            SELECT id FROM incourse_results
            WHERE roll = ?
            AND semester = ?
            AND subject = ?
            AND exam_year = ?
        ");

        $semester_value = (string)$semester_number;

        $check->bind_param(
            "ssss",
            $roll,
            $semester_value,
            $assigned_subject,
            $year
        );

        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "This student's result already exists for your subject.";

        } else {

            $stmt = $conn->prepare("
                INSERT INTO incourse_results
                (roll, student_name, semester, subject, exam_year, marks)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $marks_value = (float)$marks;

            $stmt->bind_param(
                "sssssd",
                $roll,
                $name,
                $semester_value,
                $assigned_subject,
                $year,
                $marks_value
            );

            if ($stmt->execute()) {
                header("Location: teacher_result.php?success=added");
                exit;
            } else {
                $error = "Unable to save result.";
            }
        }
    }
}

// UPDATE RESULT
if (isset($_POST['update_result'])) {

    $id = (int)($_POST['id'] ?? 0);
    $roll = trim($_POST['roll'] ?? '');
    $name = trim($_POST['student_name'] ?? '');
    $year = trim($_POST['exam_year'] ?? '');
    $marks = $_POST['marks'] ?? '';

    if (
        $id <= 0 ||
        $roll === '' ||
        $name === '' ||
        $year === '' ||
        !ctype_digit($year) ||
        !is_numeric($marks) ||
        (float)$marks < 0 ||
        (float)$marks > 100
    ) {
        $error = "Please enter valid information and marks (0-100).";
    } else {

        // Update only if the result belongs to this teacher's subject and semester
        $stmt = $conn->prepare("
            UPDATE incourse_results
            SET roll = ?,
                student_name = ?,
                exam_year = ?,
                marks = ?
            WHERE id = ?
            AND subject = ?
            AND semester = ?
        ");

        $marks_value = (float)$marks;
        $semester_value = (string)$semester_number;

        $stmt->bind_param(
            "sssdiss",
            $roll,
            $name,
            $year,
            $marks_value,
            $id,
            $assigned_subject,
            $semester_value
        );

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            header("Location: teacher_result.php?success=updated");
            exit;
        } else {
            $error = "Unable to update result.";
        }
    }
}

// DELETE RESULT
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM incourse_results
        WHERE id = ?
        AND subject = ?
        AND semester = ?
    ");

    $semester_value = (string)$semester_number;

    $stmt->bind_param(
        "iss",
        $id,
        $assigned_subject,
        $semester_value
    );

    $stmt->execute();

    header("Location: teacher_result.php?success=deleted");
    exit;
}

// SUCCESS MESSAGES
if (isset($_GET['success'])) {

    $messages = [
        'added' => 'Result added successfully!',
        'updated' => 'Result updated successfully!',
        'deleted' => 'Result deleted successfully!'
    ];

    $message = $messages[$_GET['success']] ?? '';
}

// GET ONLY THIS TEACHER'S SUBJECT RESULTS
$stmt = $conn->prepare("
    SELECT *
    FROM incourse_results
    WHERE subject = ?
    AND semester = ?
    ORDER BY id DESC
");

$semester_value = (string)$semester_number;

$stmt->bind_param(
    "ss",
    $assigned_subject,
    $semester_value
);

$stmt->execute();
$results = $stmt->get_result();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Teacher Result Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

<style>

body {
    background: #f4f7fc;
    font-family: Arial, sans-serif;
}

.main {
    max-width: 1250px;
    margin: auto;
    padding: 30px;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

.teacher-info {
    background: linear-gradient(135deg, #0b3b91, #1976d2);
    color: white;
    border-radius: 12px;
    padding: 25px;
}

.form-control {
    padding: 11px;
}

@media(max-width:768px) {
    .main {
        padding: 15px;
    }
}

</style>

</head>

<body>

<div class="main">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h2>
            <i class="fa-solid fa-square-poll-vertical text-primary"></i>
            Result Management
        </h2>

        <a href="teacher_dashboard.php" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Dashboard
        </a>
         

    </div>


    <!-- TEACHER INFORMATION -->

    <div class="teacher-info mb-4">

        <h4>
            Welcome, <?= e($teacher_name) ?>
        </h4>

        <p class="mb-1">
            <strong>Assigned Subject:</strong>
            <?= e($assigned_subject) ?>
        </p>

        <p class="mb-0">
            <strong>Assigned Semester:</strong>
            <?= e($assigned_semester) ?>
        </p>

    </div>


    <?php if ($message): ?>
        <div class="alert alert-success">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>


    <!-- ADD RESULT -->

    <div class="card p-4 mb-4">

        <h4 class="mb-3">
            <i class="fa-solid fa-plus-circle text-primary"></i>
            Add In-course Marks
        </h4>

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Student Roll</label>

                    <input type="text"
                           name="roll"
                           class="form-control"
                           required>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Student Name</label>

                    <input type="text"
                           name="student_name"
                           class="form-control"
                           required>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Subject</label>

                    <input type="text"
                           class="form-control"
                           value="<?= e($assigned_subject) ?>"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Semester</label>

                    <input type="text"
                           class="form-control"
                           value="<?= e($assigned_semester) ?>"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Exam Year</label>

                    <input type="number"
                           name="exam_year"
                           class="form-control"
                           value="<?= date('Y') ?>"
                           min="2000"
                           max="2100"
                           required>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Marks (0-100)</label>

                    <input type="number"
                           name="marks"
                           class="form-control"
                           min="0"
                           max="100"
                           step="0.01"
                           required>

                </div>

            </div>


            <button type="submit"
                    name="add_result"
                    class="btn btn-primary">

                <i class="fa-solid fa-save"></i>
                Save Marks

            </button>

        </form>

    </div>


    <!-- RESULT LIST -->

    <div class="card p-4">

        <h4 class="mb-3">Your Subject Results</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-primary">

                    <tr>
                        <th>Roll</th>
                        <th>Student Name</th>
                        <th>Year</th>
                        <th>Marks</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($results && $results->num_rows > 0): ?>

                    <?php while ($row = $results->fetch_assoc()): ?>

                        <tr>

                            <td colspan="5">

                                <form method="POST"
                                      class="row g-2 align-items-center">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$row['id'] ?>">

                                    <div class="col-md">
                                        <input type="text"
                                               name="roll"
                                               class="form-control"
                                               value="<?= e($row['roll']) ?>"
                                               required>
                                    </div>

                                    <div class="col-md">
                                        <input type="text"
                                               name="student_name"
                                               class="form-control"
                                               value="<?= e($row['student_name']) ?>"
                                               required>
                                    </div>

                                    <div class="col-md">
                                        <input type="number"
                                               name="exam_year"
                                               class="form-control"
                                               value="<?= e($row['exam_year']) ?>"
                                               min="2000"
                                               max="2100"
                                               required>
                                    </div>

                                    <div class="col-md">
                                        <input type="number"
                                               name="marks"
                                               class="form-control"
                                               value="<?= e($row['marks']) ?>"
                                               min="0"
                                               max="100"
                                               step="0.01"
                                               required>
                                    </div>

                                    <div class="col-md-auto">

                                        <button type="submit"
                                                name="update_result"
                                                class="btn btn-success btn-sm">
                                            <i class="fa-solid fa-pen"></i>
                                            Update
                                        </button>

                                        <a href="?delete=<?= (int)$row['id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Delete this result?')">
                                            <i class="fa-solid fa-trash"></i>
                                            Delete
                                        </a>

                                    </div>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No results found for your assigned subject.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
