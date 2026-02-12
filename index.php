<?php
session_start();
include 'db_connect.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);
    $phone      = trim($_POST['phone']);

    if ($full_name == "" || $email == "" || $student_id == "" || $phone == "") {
        $msg = "All fields are required!";
    } else {
        $full_name  = $conn->real_escape_string($full_name);
        $email      = $conn->real_escape_string($email);
        $student_id = $conn->real_escape_string($student_id);
        $phone      = $conn->real_escape_string($phone);

        $sql = "INSERT INTO students (full_name, email, student_id, phone)
                VALUES ('$full_name', '$email', '$student_id', '$phone')";

        if ($conn->query($sql) === TRUE) {
            $msg = "Registration successful! Please login.";
        } else {
            $msg = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h3>Student Registration</h3>

    <?php if ($msg != ""): ?>
      <p style="text-align:center;color:green;"><?php echo htmlspecialchars($msg); ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Enrollment / Student ID</label>
            <input type="text" name="student_id" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" required>
        </div>

        <button type="submit">Register</button>
    </form>

    <a class="nav-link" href="login.php">Already Registered? Login</a>
</div>
</body>
</html>
