<?php
require_once 'QuizManager.php';
session_start();
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $q = $_POST['question'] ?? '';
    $a = $_POST['option_a'] ?? '';
    $b = $_POST['option_b'] ?? '';
    $c = $_POST['option_c'] ?? '';
    $d = $_POST['option_d'] ?? '';
    $correct = strtoupper(substr(trim($_POST['correct'] ?? 'A'),0,1));
    $qm = new QuizManager();
    if($qm->addQuestion($q,$a,$b,$c,$d,$correct)){
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "Error adding question";
    }
}
?>
