<?php
session_start();
include 'db_connect.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $phone      = trim($_POST['phone']);

    $student_id = $conn->real_escape_string($student_id);
    $phone      = $conn->real_escape_string($phone);

    $sql = "SELECT * FROM students WHERE student_id='$student_id' AND phone='$phone' LIMIT 1";
    $res = $conn->query($sql);

    if ($res && $res->num_rows == 1) {
        $row = $res->fetch_assoc();

        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['full_name']  = $row['full_name'];

        // Force quiz category as 'web'
        $_SESSION['category'] = 'web';

        // Directly start quiz
        header("Location: quiz.php");
        exit();
    } else {
        $msg = "Invalid Student ID / Phone!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h3>Student Login</h3>

    <?php if ($msg != ""): ?>
      <p style="text-align:center;color:red;"><?php echo htmlspecialchars($msg); ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Enrollment / Student ID</label>
            <input type="text" name="student_id" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <a class="nav-link" href="index.php">New Student? Register</a>
</div>
</body>
</html>
