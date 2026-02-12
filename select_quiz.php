<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Check if Web quiz already completed
$web_done = false;
$sql = "SELECT web_score FROM results WHERE student_id='$student_id' LIMIT 1";
$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $web_done = ($row['web_score'] !== NULL);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['category'] = 'web';
    header("Location: quiz.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>FWD Quiz</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h3>
    <p>This is a Front-End Web Development (FWD) Quiz (25 Questions).</p>

    <?php if ($web_done): ?>
        <div style="background:#e8f5e9; padding:20px; text-align:center; border:1px solid #c8e6c9; border-radius:5px;">
            <h4 style="color:green;">You have completed the FWD Quiz!</h4>
            <a href="login.php" style="color:#007bff;">Logout</a>
        </div>
    <?php else: ?>
        <form method="post">
            <button type="submit">Start FWD Quiz</button>
        </form>
        <a href="login.php" class="nav-link">Logout</a>
    <?php endif; ?>
</div>
</body>
</html>
