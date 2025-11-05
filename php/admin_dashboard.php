<?php
session_start();
require_once 'QuizManager.php';
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");
$qm = new QuizManager();
$questions = $qm->getQuestions();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <div class="container">
    <h2>Admin Dashboard</h2>
    <p>Logged in as <?php echo htmlspecialchars($_SESSION['admin']); ?> | <a href="admin_logout.php">Logout</a></p>

    <h3>Add Question</h3>
    <form method="POST" action="add_question.php">
      <textarea name="question" placeholder="Question" required style="width:100%;height:60px"></textarea><br>
      <input name="option_a" placeholder="Option A" required><br>
      <input name="option_b" placeholder="Option B" required><br>
      <input name="option_c" placeholder="Option C"><br>
      <input name="option_d" placeholder="Option D"><br>
      <label>Correct answer (A/B/C/D):</label>
      <input name="correct" required maxlength="1" style="width:50px"><br><br>
      <button type="submit">Add</button>
    </form>

    <h3>Existing Questions</h3>
    <?php foreach($questions as $q): ?>
      <div style="background:#eee;padding:10px;margin:8px;border-radius:8px;">
        <p><strong><?php echo htmlspecialchars($q['question']); ?></strong></p>
        <ul>
          <li>A: <?php echo htmlspecialchars($q['option_a']); ?></li>
          <li>B: <?php echo htmlspecialchars($q['option_b']); ?></li>
          <li>C: <?php echo htmlspecialchars($q['option_c']); ?></li>
          <li>D: <?php echo htmlspecialchars($q['option_d']); ?></li>
        </ul>
        <p>Correct: <?php echo htmlspecialchars($q['correct_answer']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>
