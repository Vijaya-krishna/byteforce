<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.html");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Quiz</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="https://webgazer.cs.brown.edu/webgazer.js"></script>
  <script src="../assets/js/webgazer-wrapper.js"></script>
  <script src="../assets/js/app.js" defer></script>
</head>
<body>
  <div class="container">
    <h1>Quiz — Hello <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    <div id="quiz"></div>
    <button id="submitBtn" class="button">Submit</button>
    <div id="result"></div>
    <p><a href="logout.php" class="button">Logout</a></p>
  </div>

  <script>
    localStorage.setItem('user_id', '<?php echo intval($_SESSION['user_id']); ?>');
    window.addEventListener('load', function(){ if(window.startBrowserTracker) startBrowserTracker(); });
  </script>
</body>
</html>
