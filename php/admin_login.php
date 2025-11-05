<?php
session_start();
require_once 'DB.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $db = (new DB())->conn();
    $stmt = $db->prepare("SELECT id,password_hash FROM admins WHERE username = ? LIMIT 1");
    $stmt->bind_param("s",$u);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res && password_verify($p, $res['password_hash'])){
        $_SESSION['admin'] = $u;
        header("Location: admin_dashboard.php");
        exit;
    } else $error = "Invalid admin credentials";
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <div class="container">
    <h2>Admin Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      <input name="username" placeholder="Admin username" required />
      <input name="password" type="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
