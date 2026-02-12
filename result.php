<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$score = 0;
$total = 0;

// Check answers
foreach ($_POST as $key => $value) {
    if (strpos($key, 'q') === 0) {
        $question_id = substr($key, 1);
        $user_answer = $conn->real_escape_string($value);

        $sql = "SELECT correct_option FROM questions WHERE id='$question_id' AND category='web' LIMIT 1";
        $res = $conn->query($sql);

        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $total++;

            if ($user_answer === $row['correct_option']) {
                $score++;
            }
        }
    }
}

$sid = $_SESSION['student_id'];

// Ensure one row exists
$conn->query("INSERT IGNORE INTO results (student_id) VALUES ('$sid')");

// Save into web columns only
$conn->query("UPDATE results SET web_score='$score', web_total='$total' WHERE student_id='$sid'");

// Pass criteria: >= 50%
$pass = ($total > 0 && $score >= ceil($total / 2));
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h3>Quiz Result</h3>
    <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></p>

    <div class="score-display">
        Your Score: <?php echo $score; ?> / <?php echo $total; ?>
    </div>

    <p style="text-align:center; margin-top:15px;">
        <?php
        if ($pass) echo "<span style='color:green;'>Congratulations! You passed.</span>";
        else echo "<span style='color:red;'>Better luck next time.</span>";
        ?>
    </p>

    <a class="nav-link" href="logout.php">Logout</a>
</div>
</body>
</html>
