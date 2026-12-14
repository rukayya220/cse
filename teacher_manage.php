
<?php
include "auth.php";
include "config.php";

$message = "";

$semesters = [
    "1st Semester",
    "2nd Semester",
    "3rd Semester",
    "4th Semester",
    "5th Semester",
    "6th Semester",
    "7th Semester",
    "8th Semester"
];

$editTeacher = null;
$editAssignments = [];


/*
|--------------------------------------------------------------------------
| CHECK SUBJECT ASSIGNMENT
|--------------------------------------------------------------------------
| একই Semester-এর একই Subject অন্য কোনো Teacher-এর কাছে আছে কি না
*/

function hasSubjectConflict($conn, $assignments, $excludeTeacherId = 0) {

    $seen = [];

    $stmt = mysqli_prepare($conn, "
        SELECT teacher_id
        FROM teacher_subjects
        WHERE LOWER(TRIM(subject)) = LOWER(TRIM(?))
        AND semester = ?
        AND teacher_id != ?
        LIMIT 1
    ");

    if (!$stmt) {
        throw new Exception("Database query preparation failed.");
    }

    foreach ($assignments as $assignment) {

        $subject = trim($assignment['subject']);
        $semester = trim($assignment['semester']);

        $key = strtolower($subject) . '|' . strtolower($semester);

        // Same form duplicate check
        if (isset($seen[$key])) {
            return true;
        }

        $seen[$key] = true;

        // Other teacher assignment check
        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $subject,
            $semester,
            $excludeTeacherId
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            return true;
        }
    }

    return false;
}


/*
|--------------------------------------------------------------------------
| ADD TEACHER
|--------------------------------------------------------------------------
*/

if (isset($_POST['add_teacher'])) {

    $name = trim($_POST['teacher_name'] ?? '');
    $login = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    $subjects = $_POST['subject'] ?? [];
    $selectedSemesters = $_POST['semester'] ?? [];

    $assignments = [];

    foreach ($subjects as $key => $subject) {

        $subject = trim($subject);
        $semester = $selectedSemesters[$key] ?? '';

        if ($subject !== '' && in_array($semester, $semesters, true)) {

            $assignments[] = [
                'subject' => $subject,
                'semester' => $semester
            ];
        }
    }

    if ($name === '' || $login === '' || $password === '' || empty($assignments)) {

        $message = "Please enter teacher information and at least one subject.";

    } else {

        mysqli_begin_transaction($conn);

        try {

            // Check duplicate subject assignment
            if (hasSubjectConflict($conn, $assignments)) {
                throw new Exception(
                    "This subject is already assigned to another teacher for this semester!"
                );
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // First assignment kept in teachers table
            $first = $assignments[0];

            $stmt = mysqli_prepare($conn,
                "INSERT INTO teachers
                (teacher_name, login_id, password, subject, semester)
                VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $name,
                $login,
                $hashedPassword,
                $first['subject'],
                $first['semester']
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(
                    "Login ID already exists or database error."
                );
            }

            $teacher_id = mysqli_insert_id($conn);

            // Insert teacher subjects
            $insert = mysqli_prepare($conn,
                "INSERT INTO teacher_subjects
                (teacher_id, subject, semester)
                VALUES (?, ?, ?)"
            );

            foreach ($assignments as $assignment) {

                mysqli_stmt_bind_param(
                    $insert,
                    "iss",
                    $teacher_id,
                    $assignment['subject'],
                    $assignment['semester']
                );

                if (!mysqli_stmt_execute($insert)) {
                    throw new Exception(
                        "This subject is already assigned or database error."
                    );
                }
            }

            mysqli_commit($conn);

            header("Location: teacher_manage.php?success=added");
            exit;

        } catch (Exception $e) {

            mysqli_rollback($conn);
            $message = $e->getMessage();
        }
    }
}


/*
|--------------------------------------------------------------------------
| UPDATE TEACHER
|--------------------------------------------------------------------------
*/

if (isset($_POST['update_teacher'])) {

    $id = (int)($_POST['id'] ?? 0);

    $name = trim($_POST['teacher_name'] ?? '');
    $login = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    $subjects = $_POST['subject'] ?? [];
    $selectedSemesters = $_POST['semester'] ?? [];

    $assignments = [];

    foreach ($subjects as $key => $subject) {

        $subject = trim($subject);
        $semester = $selectedSemesters[$key] ?? '';

        if ($subject !== '' && in_array($semester, $semesters, true)) {

            $assignments[] = [
                'subject' => $subject,
                'semester' => $semester
            ];
        }
    }

    if ($id <= 0 || $name === '' || $login === '' || empty($assignments)) {

        $message = "Please fill all required fields and add at least one subject.";

    } else {

        mysqli_begin_transaction($conn);

        try {

            // Exclude current teacher while checking conflicts
            if (hasSubjectConflict($conn, $assignments, $id)) {
                throw new Exception(
                    "This subject is already assigned to another teacher for this semester!"
                );
            }

            $first = $assignments[0];

            if ($password !== '') {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = mysqli_prepare($conn,
                    "UPDATE teachers
                     SET teacher_name=?, login_id=?, password=?,
                         subject=?, semester=?
                     WHERE id=?"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssssi",
                    $name,
                    $login,
                    $hashedPassword,
                    $first['subject'],
                    $first['semester'],
                    $id
                );

            } else {

                $stmt = mysqli_prepare($conn,
                    "UPDATE teachers
                     SET teacher_name=?, login_id=?, subject=?, semester=?
                     WHERE id=?"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssi",
                    $name,
                    $login,
                    $first['subject'],
                    $first['semester'],
                    $id
                );
            }

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(
                    "Update failed. Login ID may already exist."
                );
            }

            // Delete old assignments
            $delete = mysqli_prepare($conn,
                "DELETE FROM teacher_subjects WHERE teacher_id=?"
            );

            mysqli_stmt_bind_param($delete, "i", $id);
            mysqli_stmt_execute($delete);

            // Insert updated assignments
            $insert = mysqli_prepare($conn,
                "INSERT INTO teacher_subjects
                (teacher_id, subject, semester)
                VALUES (?, ?, ?)"
            );

            foreach ($assignments as $assignment) {

                mysqli_stmt_bind_param(
                    $insert,
                    "iss",
                    $id,
                    $assignment['subject'],
                    $assignment['semester']
                );

                if (!mysqli_stmt_execute($insert)) {
                    throw new Exception(
                        "This subject is already assigned or database error."
                    );
                }
            }

            mysqli_commit($conn);

            header("Location: teacher_manage.php?success=updated");
            exit;

        } catch (Exception $e) {

            mysqli_rollback($conn);
            $message = $e->getMessage();
        }
    }
}


/*
|--------------------------------------------------------------------------
| DELETE TEACHER
|--------------------------------------------------------------------------
*/

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM teachers WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: teacher_manage.php?success=deleted");
    exit;
}


/*
|--------------------------------------------------------------------------
| EDIT TEACHER
|--------------------------------------------------------------------------
*/

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM teachers WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $editTeacher = mysqli_fetch_assoc($result);

    if ($editTeacher) {

        $stmt2 = mysqli_prepare($conn,
            "SELECT subject, semester
             FROM teacher_subjects
             WHERE teacher_id=?
             ORDER BY id ASC"
        );

        mysqli_stmt_bind_param($stmt2, "i", $id);
        mysqli_stmt_execute($stmt2);

        $result2 = mysqli_stmt_get_result($stmt2);

        while ($row = mysqli_fetch_assoc($result2)) {
            $editAssignments[] = $row;
        }
    }
}


/*
|--------------------------------------------------------------------------
| ALL TEACHERS
|--------------------------------------------------------------------------
*/

$teachers = mysqli_query($conn,
    "SELECT t.*,
        GROUP_CONCAT(
            CONCAT(ts.subject, ' (', ts.semester, ')')
            ORDER BY ts.id SEPARATOR ' | '
        ) AS assignments
     FROM teachers t
     LEFT JOIN teacher_subjects ts ON t.id = ts.teacher_id
     GROUP BY t.id
     ORDER BY t.id DESC"
);


/*
|--------------------------------------------------------------------------
| SUCCESS MESSAGES
|--------------------------------------------------------------------------
*/

if (isset($_GET['success'])) {

    $messages = [
        'added' => 'Teacher added successfully!',
        'updated' => 'Teacher updated successfully!',
        'deleted' => 'Teacher deleted successfully!'
    ];

    $message = $messages[$_GET['success']] ?? '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Teacher Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body {
    background: #f1f5f9;
    font-family: Arial, sans-serif;
}

.main {
    padding: 30px;
    max-width: 1400px;
    margin: auto;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

.assignment-row {
    background: #f8fafc;
    border: 1px solid #dee2e6;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 12px;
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

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h2 class="mb-0">
            <i class="fa-solid fa-chalkboard-user text-primary"></i>
            Teacher Management
        </h2>

        <a href="dashboard.php" class="btn btn-primary">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Dashboard
        </a>

    </div>


    <?php if ($message): ?>

        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <!-- TEACHER FORM -->

    <div class="card p-4 mb-4">

        <h5 class="mb-3">
            <?= $editTeacher ? "Edit Teacher" : "Add New Teacher" ?>
        </h5>

        <form method="POST">

            <?php if ($editTeacher): ?>

                <input type="hidden"
                       name="id"
                       value="<?= (int)$editTeacher['id'] ?>">

            <?php endif; ?>


            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Teacher Name</label>

                    <input type="text"
                           name="teacher_name"
                           class="form-control"
                           required
                           value="<?= htmlspecialchars($editTeacher['teacher_name'] ?? '') ?>">

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Login ID</label>

                    <input type="text"
                           name="login_id"
                           class="form-control"
                           required
                           value="<?= htmlspecialchars($editTeacher['login_id'] ?? '') ?>">

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           <?= $editTeacher ? '' : 'required' ?>
                           placeholder="<?= $editTeacher ? 'Leave blank to keep current password' : 'Enter password' ?>">

                </div>

            </div>


            <hr>


            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">Subject & Semester Assignments</h5>

                <button type="button"
                        class="btn btn-success btn-sm"
                        onclick="addAssignment()">

                    <i class="fa-solid fa-plus"></i>
                    Add Another Subject

                </button>

            </div>


            <div id="assignmentContainer">

                <?php

                if ($editTeacher && !empty($editAssignments)) {

                    $rows = $editAssignments;

                } else {

                    $rows = [
                        ['subject' => '', 'semester' => '']
                    ];

                }

                ?>


                <?php foreach ($rows as $assignment): ?>

                    <div class="assignment-row">

                        <div class="row align-items-end">

                            <div class="col-md-5 mb-2">

                                <label class="form-label">Subject Name</label>

                                <input type="text"
                                       name="subject[]"
                                       class="form-control"
                                       placeholder="Example: Database Management System"
                                       required
                                       value="<?= htmlspecialchars($assignment['subject']) ?>">

                            </div>


                            <div class="col-md-5 mb-2">

                                <label class="form-label">Semester</label>

                                <select name="semester[]"
                                        class="form-select"
                                        required>

                                    <option value="">Select Semester</option>

                                    <?php foreach ($semesters as $sem): ?>

                                        <option value="<?= htmlspecialchars($sem) ?>"
                                            <?= ($assignment['semester'] === $sem) ? 'selected' : '' ?>>

                                            <?= htmlspecialchars($sem) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <div class="col-md-2 mb-2">

                                <button type="button"
                                        class="btn btn-danger w-100"
                                        onclick="removeAssignment(this)">

                                    <i class="fa-solid fa-trash"></i>
                                    Remove

                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <?php if ($editTeacher): ?>

                <button type="submit"
                        name="update_teacher"
                        class="btn btn-primary">

                    <i class="fa-solid fa-save"></i>
                    Update Teacher

                </button>

                <a href="teacher_manage.php"
                   class="btn btn-secondary">

                    Cancel

                </a>

            <?php else: ?>

                <button type="submit"
                        name="add_teacher"
                        class="btn btn-success">

                    <i class="fa-solid fa-plus"></i>
                    Submit

                </button>

            <?php endif; ?>

        </form>

    </div>


    <!-- TEACHER LIST -->

    <div class="card p-4">

        <h5 class="mb-3">All Teachers</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">

                    <tr>
                        <th>SL</th>
                        <th>Teacher Name</th>
                        <th>Login ID</th>
                        <th>Assigned Subjects & Semesters</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                <?php if ($teachers && mysqli_num_rows($teachers) > 0): ?>

                    <?php $i = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($teachers)): ?>

                        <tr>

                            <td><?= $i++ ?></td>

                            <td>
                                <?= htmlspecialchars($row['teacher_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['login_id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['assignments'] ?? 'No subject assigned') ?>
                            </td>

                            <td>

                                <a href="?edit=<?= (int)$row['id'] ?>"
                                   class="btn btn-sm btn-primary">

                                    <i class="fa-solid fa-pen"></i>
                                    Edit

                                </a>


                                <a href="?delete=<?= (int)$row['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this teacher?')">

                                    <i class="fa-solid fa-trash"></i>
                                    Delete

                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5" class="text-center">
                            No teachers added yet.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<script>

function addAssignment() {

    const container = document.getElementById("assignmentContainer");

    const row = document.createElement("div");

    row.className = "assignment-row";

    row.innerHTML = `
        <div class="row align-items-end">

            <div class="col-md-5 mb-2">

                <label class="form-label">Subject Name</label>

                <input type="text"
                       name="subject[]"
                       class="form-control"
                       placeholder="Enter Subject Name"
                       required>

            </div>


            <div class="col-md-5 mb-2">

                <label class="form-label">Semester</label>

                <select name="semester[]"
                        class="form-select"
                        required>

                    <option value="">Select Semester</option>

                    <?php foreach ($semesters as $sem): ?>

                        <option value="<?= htmlspecialchars($sem) ?>">
                            <?= htmlspecialchars($sem) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="col-md-2 mb-2">

                <button type="button"
                        class="btn btn-danger w-100"
                        onclick="removeAssignment(this)">

                    <i class="fa-solid fa-trash"></i>
                    Remove

                </button>

            </div>

        </div>
    `;

    container.appendChild(row);

}


function removeAssignment(button) {

    const container = document.getElementById("assignmentContainer");

    if (container.children.length > 1) {

        button.closest(".assignment-row").remove();

    } else {

        alert("At least one subject assignment is required.");

    }

}

</script>

</body>
</html>
