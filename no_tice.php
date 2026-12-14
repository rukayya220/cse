
<?php
include "config.php";

// Fetch notices
$query = mysqli_query($conn, "
    SELECT * FROM notice
    ORDER BY id DESC
");

if (!$query) {
    die("Database Error: " . mysqli_error($conn));
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Notice Board | CSE Department</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">


<style>

/* GENERAL */

body {
    background: #f4f7fc;
    font-family: Arial, sans-serif;
    margin: 0;
    color: #222;
}


/* NAVBAR */

.navbar {
    background: linear-gradient(90deg, #0b3b91, #0d47a1);
    padding: 10px 0;
}

.logo {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 12px;
}

.dept-name {
    color: white;
    font-size: 20px;
    font-weight: bold;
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


/* NOTICE HERO - NO BACKGROUND */

.notice-hero {
    background: transparent;
    padding: 45px 20px 20px;
    text-align: center;
    color: #000;
}

.notice-hero h1 {
    font-size: 38px;
    font-weight: bold;
    color: #000;
}

.notice-hero p {
    font-size: 17px;
    color: #000;
    margin-bottom: 0;
}


/* NOTICE SECTION */

.notice-container {
    max-width: 1100px;
    margin: 30px auto 50px;
    padding: 0 15px;
}

.section-heading {
    text-align: center;
    margin-bottom: 30px;
}

.section-heading h2 {
    font-weight: bold;
    color: #000;
}

.section-heading p {
    color: #000;
}


/* TABLE WRAPPER */

.notice-table-wrapper {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(0,0,0,.06);
    border: 1px solid #e8edf5;
}


/* TABLE */

.notice-table {
    margin-bottom: 0;
    vertical-align: middle;
}

.notice-table thead th {
    background: #0d47a1;
    color: white;
    padding: 16px;
    font-size: 16px;
    text-align: center;
    white-space: nowrap;
}

.notice-table tbody td {
    padding: 16px;
    color: #222;
}

.notice-table tbody tr:hover {
    background: #f0f5ff;
}

.notice-title {
    font-weight: 600;
    color: #222;
}

.publish-date {
    color: #222;
    white-space: nowrap;
    font-weight: 500;
}


/* ACTION BUTTONS */

.view-btn {
    background: #0d47a1;
    color: white;
    border: none;
    padding: 8px 13px;
    border-radius: 6px;
    transition: .3s;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
}

.view-btn:hover {
    background: #082d70;
    color: white;
}

.download-btn {
    background: #198754;
    color: white;
    padding: 8px 13px;
    border-radius: 6px;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    transition: .3s;
}

.download-btn:hover {
    background: #146c43;
    color: white;
}


/* EMPTY NOTICE */

.empty-notice {
    text-align: center;
    padding: 45px 15px;
    color: #000;
}

.empty-notice i {
    font-size: 45px;
    color: #0d47a1;
    margin-bottom: 15px;
}


/* MODAL */

.notice-modal-image {
    width: 100%;
    max-height: 75vh;
    object-fit: contain;
    background: #f1f1f1;
    border-radius: 8px;
}

.modal-title {
    font-weight: bold;
    color: #000;
}


/* FOOTER */

.footer {
    background: #0b3b91;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 60px;
}


/* RESPONSIVE */

@media(max-width: 768px) {

    .notice-hero h1 {
        font-size: 28px;
    }

    .dept-name {
        font-size: 15px;
    }

    .logo {
        width: 50px;
        height: 50px;
    }

    .notice-table-wrapper {
        padding: 12px;
    }

    .notice-table thead th,
    .notice-table tbody td {
        padding: 12px;
        font-size: 14px;
    }

}

</style>

</head>


<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center"
           href="index.php">

            <img src="img/Untitled-1.png"
                 class="logo"
                 alt="CSE Logo">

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
                    <a class="nav-link" href="index.php#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="notices.php">Notice</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#projects">Projects</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#gallery">Gallery</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="Result.php">Result</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#contact">Contact</a>
                </li>

            </ul>

        </div>

    </div>

</nav>



<!-- NOTICE BOARD HEADING -->

<section class="notice-hero">

    <h1>
        <i class="fa-solid fa-bullhorn"></i>
        Notice Board
    </h1>

    <p>
        Latest News, Announcements & Department Updates
    </p>

</section>



<!-- NOTICE TABLE -->

<div class="notice-container">

   


    <div class="notice-table-wrapper">

        <div class="table-responsive">

            <table class="table table-bordered table-hover notice-table">

                <thead>

                    <tr>
                        <th width="10%">SL</th>
                        <th width="45%">Notice</th>
                        <th width="20%">Publish Date</th>
                        <th width="25%">View & Download</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if (mysqli_num_rows($query) > 0): ?>

                        <?php $sl = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($query)): ?>

                            <?php
                                $image = trim($row['notice_image'] ?? '');
                                $title = $row['notice_title'] ?? '';
                                $date = $row['notice_date'] ?? '';

                                // Only allow paths inside uploads/notices/
                                $validImage = (
                                    $image !== '' &&
                                    strpos($image, 'uploads/notices/') === 0 &&
                                    !preg_match('/\.\./', $image)
                                );
                            ?>

                            <tr>

                                <!-- SL -->

                                <td class="text-center">
                                    <?= $sl++ ?>
                                </td>


                                <!-- NOTICE -->

                                <td class="notice-title">

                                    <i class="fa-regular fa-file-lines text-primary me-2"></i>

                                    <?= clean($title) ?>

                                </td>


                                <!-- PUBLISH DATE -->

                                <td class="publish-date text-center">

                                    <i class="fa-regular fa-calendar-days me-1"></i>

                                    <?= clean($date) ?>

                                </td>


                                <!-- VIEW AND DOWNLOAD -->

                                <td class="text-center">

                                    <?php if ($validImage): ?>

                                        <button
                                            type="button"
                                            class="view-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#noticeModal"
                                            data-image="<?= clean($image) ?>"
                                            data-title="<?= clean($title) ?>">

                                            <i class="fa-solid fa-eye"></i>
                                            View

                                        </button>


                                        <a
                                            href="<?= clean($image) ?>"
                                            download
                                            class="download-btn">

                                            <i class="fa-solid fa-download"></i>
                                            Download

                                        </a>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Image Not Available
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>


                    <?php else: ?>

                        <tr>

                            <td colspan="4">

                                <div class="empty-notice">

                                    <i class="fa-solid fa-bell-slash"></i>

                                    <h4>No Notices Available</h4>

                                    <p class="mb-0">
                                        There are currently no notices to display.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>



<!-- NOTICE IMAGE MODAL -->

<div class="modal fade"
     id="noticeModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="modalNoticeTitle">
                    Notice
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>


            <div class="modal-body text-center">

                <img id="modalNoticeImage"
                     src=""
                     class="notice-modal-image"
                     alt="Notice Image">

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>



<!-- FOOTER -->

<footer class="footer">

    <p class="mb-0">
        © <?= date('Y') ?> Computer Science & Engineering Department.
        All Rights Reserved.
    </p>

</footer>



<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<!-- IMAGE POPUP SCRIPT -->

<script>

const noticeModal = document.getElementById('noticeModal');

noticeModal.addEventListener('show.bs.modal', function (event) {

    const button = event.relatedTarget;

    const image = button.getAttribute('data-image');

    const title = button.getAttribute('data-title');

    document.getElementById('modalNoticeImage').src = image;

    document.getElementById('modalNoticeTitle').textContent = title;

});


noticeModal.addEventListener('hidden.bs.modal', function () {

    document.getElementById('modalNoticeImage').src = '';

});

</script>


</body>
</html>
