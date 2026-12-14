
<?php
include "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Image upload function
function uploadNoticeImage($file) {

    $uploadDir = "uploads/notices/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (
        !isset($file) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Maximum 5 MB
    if ($file['size'] > 5 * 1024 * 1024) {
        return false;
    }

    // Check actual image type
    $imageInfo = getimagesize($file['tmp_name']);

    if ($imageInfo === false) {
        return false;
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $mime = $imageInfo['mime'];

    if (!isset($allowedTypes[$mime])) {
        return false;
    }

    $extension = $allowedTypes[$mime];

    $fileName = bin2hex(random_bytes(16)) . "." . $extension;

    $destination = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $destination;
    }

    return false;
}


// Delete old image
function deleteNoticeImage($imagePath) {

    $prefix = "uploads/notices/";

    if (
        $imagePath &&
        strpos($imagePath, $prefix) === 0 &&
        !preg_match('/\.\./', $imagePath) &&
        is_file($imagePath)
    ) {
        unlink($imagePath);
    }
}


// ADD NOTICE
if (isset($_POST['add_notice'])) {

    $date = trim($_POST['date'] ?? '');
    $title = trim($_POST['title'] ?? '');

    $image = uploadNoticeImage($_FILES['notice_image'] ?? null);

    if ($image === false) {

        $error = "Invalid image! JPG, PNG or WEBP image up to 5 MB is allowed.";

    } elseif ($date === '' || $title === '') {

        if ($image) {
            deleteNoticeImage($image);
        }

        $error = "Please fill all required fields.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO notice (notice_date, notice_title, notice_image)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sss", $date, $title, $image);

        if (mysqli_stmt_execute($stmt)) {

            header("Location: notice.php?success=added");
            exit;

        } else {

            if ($image) {
                deleteNoticeImage($image);
            }

            $error = "Notice could not be added.";
        }
    }
}


// DELETE NOTICE
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT notice_image FROM notice WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM notice WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            deleteNoticeImage($row['notice_image']);

        }
    }

    header("Location: notice.php?success=deleted");
    exit;
}


// UPDATE NOTICE
if (isset($_POST['update_notice'])) {

    $id = (int)($_POST['id'] ?? 0);
    $date = trim($_POST['date'] ?? '');
    $title = trim($_POST['title'] ?? '');

    if ($id <= 0 || $date === '' || $title === '') {

        $error = "Please fill all required fields.";

    } else {

        // Get existing image
        $stmt = mysqli_prepare(
            $conn,
            "SELECT notice_image FROM notice WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $oldRow = mysqli_fetch_assoc($result);

        if (!$oldRow) {

            $error = "Notice not found.";

        } else {

            $newImage = null;

            // Upload new image only if selected
            if (
                isset($_FILES['notice_image']) &&
                $_FILES['notice_image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $newImage = uploadNoticeImage($_FILES['notice_image']);

                if ($newImage === false) {
                    $error = "Invalid image! JPG, PNG or WEBP image up to 5 MB is allowed.";
                }
            }

            if (!isset($error)) {

                if ($newImage !== null) {

                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE notice
                         SET notice_date = ?, notice_title = ?, notice_image = ?
                         WHERE id = ?"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssi",
                        $date,
                        $title,
                        $newImage,
                        $id
                    );

                } else {

                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE notice
                         SET notice_date = ?, notice_title = ?
                         WHERE id = ?"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssi",
                        $date,
                        $title,
                        $id
                    );
                }

                if (mysqli_stmt_execute($stmt)) {

                    if ($newImage !== null) {
                        deleteNoticeImage($oldRow['notice_image']);
                    }

                    header("Location: notice.php?success=updated");
                    exit;

                } else {

                    if ($newImage !== null) {
                        deleteNoticeImage($newImage);
                    }

                    $error = "Notice could not be updated.";
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Notice Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    background: #f4f7fc;
    font-family: Arial, sans-serif;
}

.main-container {
    max-width: 1150px;
    margin: 40px auto;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,.06);
}

h2 {
    font-weight: bold;
    color: #123d7a;
}

.notice-image {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid #ddd;
}

.preview-image {
    max-width: 100%;
    max-height: 200px;
    object-fit: contain;
    margin-top: 10px;
    display: none;
}

.table td {
    vertical-align: middle;
}

</style>

</head>


<body>

<div class="container main-container">

    <h2 class="mb-4">Notice Management</h2>

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        ← Dashboard
    </a>


    <!-- MESSAGES -->

    <?php if (isset($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <?php if (isset($_GET['success'])): ?>

        <div class="alert alert-success">

            <?php
            if ($_GET['success'] === 'added') {
                echo "Notice added successfully!";
            } elseif ($_GET['success'] === 'updated') {
                echo "Notice updated successfully!";
            } elseif ($_GET['success'] === 'deleted') {
                echo "Notice deleted successfully!";
            }
            ?>

        </div>

    <?php endif; ?>


    <!-- ADD NOTICE -->

    <div class="card p-4 mb-4">

        <h4 class="mb-3">Add New Notice</h4>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">

                <label class="form-label">Publish Date</label>

                <input
                    type="text"
                    name="date"
                    class="form-control"
                    placeholder="10 June 2026"
                    required>

            </div>


            <div class="mb-3">

                <label class="form-label">Notice Title</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Enter Notice Title"
                    required>

            </div>


            <div class="mb-3">

                <label class="form-label">Upload Notice Image</label>

                <input
                    type="file"
                    name="notice_image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="previewAddImage(event)">

                <small class="text-muted">
                    JPG, PNG or WEBP. Maximum size 5 MB.
                </small>

                <br>

                <img id="addPreview" class="preview-image" alt="Image preview">

            </div>


            <button
                type="submit"
                name="add_notice"
                class="btn btn-success">

                + Add Notice

            </button>

        </form>

    </div>



    <!-- NOTICE LIST -->

    <div class="card p-4">

        <h4 class="mb-3">All Notices</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-primary">

                    <tr>

                        <th>ID</th>
                        <th>Publish Date</th>
                        <th>Notice Title</th>
                        <th>Image</th>
                        <th>Update Image</th>
                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    $result = mysqli_query(
                        $conn,
                        "SELECT * FROM notice ORDER BY id DESC"
                    );

                    while ($row = mysqli_fetch_assoc($result)):

                        $image = $row['notice_image'] ?? '';

                    ?>

                    <tr>

                        <form method="POST" enctype="multipart/form-data">

                            <td>

                                <?= (int)$row['id'] ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$row['id'] ?>">

                            </td>


                            <td>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="date"
                                    value="<?= htmlspecialchars($row['notice_date']) ?>"
                                    required>

                            </td>


                            <td>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="title"
                                    value="<?= htmlspecialchars($row['notice_title']) ?>"
                                    required>

                            </td>


                            <!-- CURRENT IMAGE -->

                            <td class="text-center">

                                <?php if ($image && file_exists($image)): ?>

                                    <a href="<?= htmlspecialchars($image) ?>"
                                       target="_blank">

                                        <img
                                            src="<?= htmlspecialchars($image) ?>"
                                            class="notice-image"
                                            alt="Notice Image">

                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">
                                        No Image
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- NEW IMAGE -->

                            <td>

                                <input
                                    type="file"
                                    name="notice_image"
                                    class="form-control form-control-sm"
                                    accept="image/jpeg,image/png,image/webp">

                                <small class="text-muted">
                                    Optional
                                </small>

                            </td>


                            <!-- ACTION -->

                            <td>

                                <button
                                    type="submit"
                                    name="update_notice"
                                    class="btn btn-primary btn-sm mb-1">

                                    Update

                                </button>


                                <a
                                    href="notice.php?delete=<?= (int)$row['id'] ?>"
                                    class="btn btn-danger btn-sm mb-1"
                                    onclick="return confirm('Delete this notice?')">

                                    Delete

                                </a>

                            </td>

                        </form>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<script>

function previewAddImage(event) {

    const image = document.getElementById('addPreview');

    const file = event.target.files[0];

    if (file) {

        image.src = URL.createObjectURL(file);

        image.style.display = 'block';

    } else {

        image.style.display = 'none';

    }

}

</script>


</body>
</html>
