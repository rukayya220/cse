<?php
include 'auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        empty($name) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        empty($message)
    ) {
        die("Please fill all fields correctly.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, message)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        echo "<script>
            alert('Message sent successfully!');
            window.location.href='index.php';
        </script>";
    } else {
        echo "Database Error: " . $stmt->error;
    }

    $stmt->close();
}
?>