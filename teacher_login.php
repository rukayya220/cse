<?php
include "config.php";

$error = "";

if (isset($_SESSION['teacher_id'])) {
    header("Location: teacher_dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login_id = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login_id == "" || $password == "") {
        $error = "Please enter Login ID and Password.";
    } else {

        $stmt = $conn->prepare("SELECT * FROM teachers WHERE login_id = ?");
        $stmt->bind_param("s", $login_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $teacher = $result->fetch_assoc();

            if (password_verify($password, $teacher['password'])) {

                session_regenerate_id(true);

                $_SESSION['teacher_id'] = $teacher['id'];
                $_SESSION['teacher_name'] = $teacher['teacher_name'];
                $_SESSION['teacher_subject'] = $teacher['subject'];
                $_SESSION['teacher_semester'] = $teacher['semester'];

                header("Location: teacher_dashboard.php");
                exit;

            } else {
                $error = "Incorrect Password!";
            }

        } else {
            $error = "Teacher account not found!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Login | CSE Department</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0b3b91, #1976d2);
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 40px 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.25);
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background: #e8f0fe;
            color: #0d47a1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 18px;
        }

        h3 {
            color: #0b3b91;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .form-control {
            height: 48px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #0d47a1;
            box-shadow: 0 0 0 0.2rem rgba(13,71,161,0.15);
        }

        .login-btn {
            width: 100%;
            height: 48px;
            background: #0d47a1;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 17px;
            margin-top: 15px;
        }

        .login-btn:hover {
            background: #082e70;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #0d47a1;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .toggle-password {
            position: absolute;
            right: 15px;
            top: 15px;
            cursor: pointer;
            color: #777;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="login-icon">
        <i class="fas fa-chalkboard-teacher"></i>
    </div>

    <h3>Teacher Login</h3>

    <p class="subtitle">CSE Department Portal</p>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger text-center">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Login ID</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>

                <input
                    type="text"
                    name="login_id"
                    class="form-control"
                    placeholder="Enter your Login ID"
                    required
                >
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Enter your Password"
                    required
                >

                <i class="fas fa-eye toggle-password"
                   onclick="togglePassword()"></i>
            </div>
        </div>

        <button type="submit" class="login-btn">
            <i class="fas fa-sign-in-alt me-2"></i>
            Login
        </button>

    </form>

    <a href="dashboard.php" class="back-link">
    <i class="fas fa-arrow-left me-1"></i>
    Back to Admin Panel
</a>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>

</body>
</html>