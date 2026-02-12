<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$_SESSION['category'] = 'web';
$student_id = $_SESSION['student_id'];

// Check if already completed
$done = false;
$chk = $conn->query("SELECT web_score FROM results WHERE student_id='$student_id' LIMIT 1");
if ($chk && $chk->num_rows > 0) {
    $r = $chk->fetch_assoc();
    $done = ($r['web_score'] !== NULL);
}

if ($done) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>
          <link rel='stylesheet' href='style.css'><title>Quiz Completed</title></head><body>
          <div class='container'>
          <h3>You have already completed the quiz!</h3>
          <a class='nav-link' href='logout.php'>Logout</a>
          </div></body></html>";
    exit();
}

// Fetch 25 questions
$sql = "SELECT * FROM questions WHERE category='web' ORDER BY id ASC LIMIT 25";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("No questions found. Please insert 25 questions in the database.");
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
    <h3>FWD Quiz (HTML + PHP)</h3>
    <p>Student: <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></p>

    <form action="result.php" method="post">
        <?php
        $qno = 1;
        while ($row = $result->fetch_assoc()) {
            $qid = $row['id'];
            echo "<div class='question-box'>";
            echo "<p><b>Q$qno: " . htmlspecialchars($row['question_text']) . "</b></p>";

            echo "<label><input type='radio' name='q$qid' value='A' required> " . htmlspecialchars($row['option_a']) . "</label><br>";
            echo "<label><input type='radio' name='q$qid' value='B'> " . htmlspecialchars($row['option_b']) . "</label><br>";
            echo "<label><input type='radio' name='q$qid' value='C'> " . htmlspecialchars($row['option_c']) . "</label><br>";
            echo "<label><input type='radio' name='q$qid' value='D'> " . htmlspecialchars($row['option_d']) . "</label><br>";

            echo "</div>";
            $qno++;
        }
        ?>

        <button type="submit">Submit Quiz</button>
    </form>

    <a class="nav-link" href="logout.php">Logout</a>
</div>
</body>
</html>
