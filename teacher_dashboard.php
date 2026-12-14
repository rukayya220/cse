
<?php
include "teacher_auth.php";
include "config.php";

$teacher_id = (int)$_SESSION['teacher_id'];

$message = "";
$error = "";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Teacher information
$stmt = $conn->prepare("SELECT teacher_name FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$teacher = $stmt->get_result()->fetch_assoc();

if (!$teacher) {
    header("Location: teacher_login.php");
    exit;
}

$teacher_name = $teacher['teacher_name'];

// Assigned semesters
$stmt = $conn->prepare("
    SELECT DISTINCT semester
    FROM teacher_subjects
    WHERE teacher_id = ?
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();

$assignedSemesters = [];
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $assignedSemesters[] = $row['semester'];
}

usort($assignedSemesters, function($a, $b) {
    return (int)$a - (int)$b;
});

// Selected semester
$selected_semester = $_POST['semester'] ?? $_GET['semester'] ?? '';

if (!in_array($selected_semester, $assignedSemesters, true)) {
    $selected_semester = '';
}

// Assigned subjects
$assignedSubjects = [];

if ($selected_semester !== '') {
    $stmt = $conn->prepare("
        SELECT subject
        FROM teacher_subjects
        WHERE teacher_id = ?
        AND semester = ?
        ORDER BY subject
    ");
    $stmt->bind_param("is", $teacher_id, $selected_semester);
    $stmt->execute();

    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $assignedSubjects[] = $row['subject'];
    }
}

// Selected subject
$selected_subject = $_POST['subject'] ?? $_GET['subject'] ?? '';

if (!in_array($selected_subject, $assignedSubjects, true)) {
    $selected_subject = '';
}

$semester_number = $selected_semester !== ''
    ? (string)(int)$selected_semester
    : '';

// Assignment validation
function isAssigned($conn, $teacher_id, $semester, $subject) {
    $stmt = $conn->prepare("
        SELECT id
        FROM teacher_subjects
        WHERE teacher_id = ?
        AND semester = ?
        AND subject = ?
        LIMIT 1
    ");
    $stmt->bind_param("iss", $teacher_id, $semester, $subject);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}

// Redirect helper
function resultRedirect($semester, $subject, $status) {
    $url = basename($_SERVER['PHP_SELF']) . "?" . http_build_query([
        'semester' => $semester,
        'subject'  => $subject,
        'success'  => $status
    ]);

    header("Location: " . $url);
    exit;
}

// ADD RESULT
if (isset($_POST['add_result'])) {

    $roll  = trim($_POST['roll'] ?? '');
    $name  = trim($_POST['student_name'] ?? '');
    $year  = trim($_POST['exam_year'] ?? '');
    $marks = $_POST['marks'] ?? '';

    if (!isAssigned($conn, $teacher_id, $selected_semester, $selected_subject)) {
        $error = "You are not assigned to this subject.";

    } elseif (
        $roll === '' ||
        $name === '' ||
        !ctype_digit($year) ||
        (int)$year < 2000 ||
        (int)$year > 2100 ||
        !is_numeric($marks) ||
        (float)$marks < 0 ||
        (float)$marks > 40
    ) {
        $error = "Please enter valid information. Marks must be between 0 and 40.";

    } else {

        $check = $conn->prepare("
            SELECT id
            FROM incourse_results
            WHERE roll = ?
            AND semester = ?
            AND subject = ?
            AND exam_year = ?
        ");
        $check->bind_param("ssss", $roll, $semester_number, $selected_subject, $year);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "This student's result already exists.";

        } else {

            $marks_value = (float)$marks;

            $stmt = $conn->prepare("
                INSERT INTO incourse_results
                (roll, student_name, semester, subject, exam_year, marks)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "sssssd",
                $roll,
                $name,
                $semester_number,
                $selected_subject,
                $year,
                $marks_value
            );

            if ($stmt->execute()) {
                resultRedirect($selected_semester, $selected_subject, 'added');
            } else {
                $error = "Unable to save result.";
            }
        }
    }
}

// UPDATE RESULT
if (isset($_POST['update_result'])) {

    $id    = (int)($_POST['id'] ?? 0);
    $roll  = trim($_POST['roll'] ?? '');
    $name  = trim($_POST['student_name'] ?? '');
    $year  = trim($_POST['exam_year'] ?? '');
    $marks = $_POST['marks'] ?? '';

    if (
        $id <= 0 ||
        !isAssigned($conn, $teacher_id, $selected_semester, $selected_subject)
    ) {
        $error = "Invalid subject assignment.";

    } elseif (
        $roll === '' ||
        $name === '' ||
        !ctype_digit($year) ||
        (int)$year < 2000 ||
        (int)$year > 2100 ||
        !is_numeric($marks) ||
        (float)$marks < 0 ||
        (float)$marks > 40
    ) {
        $error = "Please enter valid information. Marks must be between 0 and 40.";

    } else {

        $marks_value = (float)$marks;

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
        $stmt->bind_param(
            "sssdiss",
            $roll,
            $name,
            $year,
            $marks_value,
            $id,
            $selected_subject,
            $semester_number
        );

        if ($stmt->execute()) {
            resultRedirect($selected_semester, $selected_subject, 'updated');
        } else {
            $error = "Unable to update result.";
        }
    }
}

// DELETE RESULT
if (isset($_POST['delete_result'])) {

    $id = (int)($_POST['id'] ?? 0);

    if (
        $id > 0 &&
        isAssigned($conn, $teacher_id, $selected_semester, $selected_subject)
    ) {
        $stmt = $conn->prepare("
            DELETE FROM incourse_results
            WHERE id = ?
            AND subject = ?
            AND semester = ?
        ");
        $stmt->bind_param("iss", $id, $selected_subject, $semester_number);
        $stmt->execute();

        resultRedirect($selected_semester, $selected_subject, 'deleted');

    } else {
        $error = "Invalid subject assignment.";
    }
}

// Success messages
if (isset($_GET['success'])) {

    $messages = [
        'added'   => 'Marks saved successfully!',
        'updated' => 'Result updated successfully!',
        'deleted' => 'Result deleted successfully!'
    ];

    $message = $messages[$_GET['success']] ?? '';
}

// Get results
$results = false;

if (
    $selected_semester !== '' &&
    $selected_subject !== '' &&
    isAssigned($conn, $teacher_id, $selected_semester, $selected_subject)
) {
    $stmt = $conn->prepare("
        SELECT *
        FROM incourse_results
        WHERE subject = ?
        AND semester = ?
        ORDER BY id DESC
    ");
    $stmt->bind_param("ss", $selected_subject, $semester_number);
    $stmt->execute();

    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Teacher Result Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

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

.form-control,
.form-select {
    padding: 11px;
}

/* Header buttons */
.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.header-actions .btn {
    white-space: nowrap;
}

@media (max-width: 768px) {
    .main {
        padding: 15px;
    }

    .header-actions {
        width: 100%;
    }
}
</style>

</head>

<body>

<div class="main">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h2 class="mb-0">
            <i class="fa-solid fa-square-poll-vertical text-primary"></i>
            Result Management
        </h2>

        <!-- Dashboard and Logout buttons -->
        <div class="header-actions">

            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Dashboard
            </a>

            <a href="teacher_logout.php"
               class="btn btn-danger"
               onclick="return confirm('Are you sure you want to logout?')">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>

        </div>

    </div>

    <!-- TEACHER INFORMATION -->
    <div class="teacher-info mb-4">

        <h4>Welcome, <?= e($teacher_name) ?></h4>

        <p class="mb-0">
            <strong>Assigned Semesters:</strong>
            <?= count($assignedSemesters) ?> Semester(s)
        </p>

    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <!-- SEMESTER AND SUBJECT SELECTION -->
    <div class="card p-4 mb-4">

        <h4 class="mb-3">
            <i class="fa-solid fa-filter text-primary"></i>
            Select Semester & Subject
        </h4>

        <form method="GET" action="<?= e(basename($_SERVER['PHP_SELF'])) ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Semester</label>

                    <select name="semester"
                            class="form-select"
                            onchange="this.form.submit()"
                            required>

                        <option value="">Choose Semester</option>

                        <?php foreach ($assignedSemesters as $sem): ?>
                            <option value="<?= e($sem) ?>"
                                <?= $selected_semester === $sem ? 'selected' : '' ?>>
                                <?= e($sem) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Subject</label>

                    <select name="subject"
                            class="form-select"
                            onchange="this.form.submit()"
                            <?= $selected_semester === '' ? 'disabled' : '' ?>
                            required>

                        <option value="">Choose Subject</option>

                        <?php foreach ($assignedSubjects as $sub): ?>
                            <option value="<?= e($sub) ?>"
                                <?= $selected_subject === $sub ? 'selected' : '' ?>>
                                <?= e($sub) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

        </form>

    </div>

    <?php if ($selected_semester !== '' && $selected_subject !== ''): ?>

    <!-- CURRENT SELECTION -->
    <div class="card p-3 mb-4">

        <h5 class="mb-2">Current Selection</h5>

        <p class="mb-1">
            <strong>Semester:</strong> <?= e($selected_semester) ?>
        </p>

        <p class="mb-1">
            <strong>Subject:</strong> <?= e($selected_subject) ?>
        </p>

        <p class="mb-0">
            <strong>Maximum Marks:</strong>
            <span class="badge bg-success">40</span>
        </p>

    </div>

    <!-- ADD RESULT -->
    <div class="card p-4 mb-4">

        <h4 class="mb-3">
            <i class="fa-solid fa-plus-circle text-primary"></i>
            Add In-course Marks
        </h4>

        <form method="POST" action="<?= e(basename($_SERVER['PHP_SELF'])) ?>">

            <input type="hidden" name="semester" value="<?= e($selected_semester) ?>">
            <input type="hidden" name="subject" value="<?= e($selected_subject) ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Roll</label>
                    <input type="text" name="roll" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="student_name" class="form-control" required>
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
                    <label class="form-label">Marks (0-40)</label>
                    <input type="number"
                           name="marks"
                           class="form-control"
                           min="0"
                           max="40"
                           step="0.01"
                           required>
                </div>

            </div>

            <button type="submit" name="add_result" class="btn btn-primary">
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
                        <th>Marks (40)</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($results && $results->num_rows > 0): ?>

                    <?php while ($row = $results->fetch_assoc()): ?>

                        <tr>

                            <td><?= e($row['roll']) ?></td>
                            <td><?= e($row['student_name']) ?></td>
                            <td><?= e($row['exam_year']) ?></td>
                            <td><?= e($row['marks']) ?></td>

                            <td>

                                <button type="button"
                                        class="btn btn-primary btn-sm mb-1"
                                        onclick="editResult(<?= (int)$row['id'] ?>)">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit
                                </button>

                                <form id="edit<?= (int)$row['id'] ?>"
                                      method="POST"
                                      action="<?= e(basename($_SERVER['PHP_SELF'])) ?>"
                                      class="d-none mt-2">

                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="semester" value="<?= e($selected_semester) ?>">
                                    <input type="hidden" name="subject" value="<?= e($selected_subject) ?>">

                                    <input type="text"
                                           name="roll"
                                           class="form-control mb-2"
                                           value="<?= e($row['roll']) ?>"
                                           placeholder="Roll"
                                           required>

                                    <input type="text"
                                           name="student_name"
                                           class="form-control mb-2"
                                           value="<?= e($row['student_name']) ?>"
                                           placeholder="Student Name"
                                           required>

                                    <input type="number"
                                           name="exam_year"
                                           class="form-control mb-2"
                                           value="<?= e($row['exam_year']) ?>"
                                           min="2000"
                                           max="2100"
                                           required>

                                    <input type="number"
                                           name="marks"
                                           class="form-control mb-2"
                                           value="<?= e($row['marks']) ?>"
                                           min="0"
                                           max="40"
                                           step="0.01"
                                           required>

                                    <button type="submit"
                                            name="update_result"
                                            class="btn btn-success btn-sm">
                                        <i class="fa-solid fa-save"></i>
                                        Save Update
                                    </button>

                                    <button type="button"
                                            class="btn btn-secondary btn-sm"
                                            onclick="cancelEdit(<?= (int)$row['id'] ?>)">
                                        Cancel
                                    </button>

                                </form>

                                <form method="POST"
                                      action="<?= e(basename($_SERVER['PHP_SELF'])) ?>"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete?')">

                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="semester" value="<?= e($selected_semester) ?>">
                                    <input type="hidden" name="subject" value="<?= e($selected_subject) ?>">

                                    <button type="submit"
                                            name="delete_result"
                                            class="btn btn-danger btn-sm mb-1">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No results found for this subject.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <?php elseif ($selected_semester !== ''): ?>

        <div class="alert alert-info">
            Please select a subject for <?= e($selected_semester) ?>.
        </div>

    <?php else: ?>

        <div class="alert alert-info">
            Please select a semester to manage your assigned subjects.
        </div>

    <?php endif; ?>

</div>

<script>
function editResult(id) {
    document.getElementById('edit' + id).classList.remove('d-none');
}

function cancelEdit(id) {
    document.getElementById('edit' + id).classList.add('d-none');
}
</script>

</body>
</html>
