<?php
require_once 'Auth.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $auth = new Auth();
    $res = $auth->login($u,$p);
    if($res === true) {
        echo "<script>localStorage.setItem('user_id', '".intval($_SESSION['user_id'])."'); window.location='../php/quiz.php';</script>";
    } elseif($res === 'suspended') {
        echo "<script>alert('Account suspended due to fouls'); window.location='../index.html';</script>";
    } else {
        echo "<script>alert('Invalid credentials'); window.location='../index.html';</script>";
    }
}
?>
