<?php
session_start();
include 'db_connect.php';

$message = "";

// Add Question
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_question'])) {
    $category = $_POST['category'];
    $question = $conn->real_escape_string($_POST['question']);
    $opt_a = $conn->real_escape_string($_POST['opt_a']);
    $opt_b = $conn->real_escape_string($_POST['opt_b']);
    $opt_c = $conn->real_escape_string($_POST['opt_c']);
    $opt_d = $conn->real_escape_string($_POST['opt_d']);
    $correct = $_POST['correct'];

    $sql = "INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_option)
            VALUES ('$category', '$question', '$opt_a', '$opt_b', '$opt_c', '$opt_d', '$correct')";

    if ($conn->query($sql) === TRUE) {
        $message = "Question added!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Delete question
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM questions WHERE id=$id");
    header("Location: admin.php");
    exit();
}

// Fetch marksheet style results (one row per student)
$results_sql = "
SELECT
    s.student_id,
    s.full_name,
    r.web_score, r.web_total,
    r.dbms_score, r.dbms_total,
    r.gk_score, r.gk_total,
    r.updated_at
FROM students s
LEFT JOIN results r ON r.student_id = s.student_id
ORDER BY r.updated_at DESC
";
$results_data = $conn->query($results_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 1000px;">
    <h3>Admin Panel</h3>

    <div style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h4>Add New Question</h4>
        <?php if($message != "") echo "<p style='color:green'>$message</p>"; ?>
        <form action="admin.php" method="post">
            <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                <select name="category" style="width: 30%;">
                    <option value="web">Web</option>
                    <option value="dbms">DBMS</option>
                    <option value="gk">GK</option>
                </select>
                <input type="text" name="question" placeholder="Question Text" required style="width: 65%;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <input type="text" name="opt_a" placeholder="Option A" required>
                <input type="text" name="opt_b" placeholder="Option B" required>
                <input type="text" name="opt_c" placeholder="Option C" required>
                <input type="text" name="opt_d" placeholder="Option D" required>
            </div>
            <div style="margin-top: 10px; display: flex; gap: 10px;">
                <select name="correct">
                    <option value="A">Correct: A</option>
                    <option value="B">Correct: B</option>
                    <option value="C">Correct: C</option>
                    <option value="D">Correct: D</option>
                </select>
                <button type="submit" name="add_question" style="width: auto; padding: 10px 20px;">Add</button>
            </div>
        </form>
    </div>

    <h4>Student Marksheet (One Row Per Student)</h4>
    <div style="overflow-x:auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
            <tr style="background: #ddd; text-align: left;">
                <th style="padding: 8px;">Student ID</th>
                <th style="padding: 8px;">Name</th>
                <th style="padding: 8px;">Web</th>
                <th style="padding: 8px;">DBMS</th>
                <th style="padding: 8px;">GK</th>
                <th style="padding: 8px;">Last Update</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($results_data && $results_data->num_rows > 0): ?>
                <?php while($row = $results_data->fetch_assoc()): ?>
                    <tr>
                        <td style="padding: 8px; border-bottom: 1px solid #ddd;"><?php echo htmlspecialchars($row['student_id']); ?></td>
                        <td style="padding: 8px; border-bottom: 1px solid #ddd;"><?php echo htmlspecialchars($row['full_name']); ?></td>

                        <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                            <?php echo ($row['web_score'] === NULL) ? "-" : ($row['web_score'] . "/" . $row['web_total']); ?>
                        </td>

                        <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                            <?php echo ($row['dbms_score'] === NULL) ? "-" : ($row['dbms_score'] . "/" . $row['dbms_total']); ?>
                        </td>

                        <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                            <?php echo ($row['gk_score'] === NULL) ? "-" : ($row['gk_score'] . "/" . $row['gk_total']); ?>
                        </td>

                        <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                            <?php
                            echo ($row['updated_at'] ? date('Y-m-d H:i', strtotime($row['updated_at'])) : "-");
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="padding: 10px; text-align: center;">No results found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <br>
    <a href="index.php" class="nav-link">Back to Home</a>
</div>
</body>
</html>
