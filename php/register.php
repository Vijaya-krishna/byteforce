<?php
require_once 'User.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $pwd = $_POST['password'] ?? '';
    if($username === '' || $pwd === '') { header("Location: ../index.html?err=fill"); exit; }
    $user = new User();
    if($user->register($username, $pwd)) header("Location: ../index.html?ok=1");
    else header("Location: ../index.html?err=exists");
}
?>
