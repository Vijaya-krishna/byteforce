<?php
require_once 'QuizManager.php';
require_once 'DB.php';
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','msg'=>'not logged']); exit; }

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$answers = $data['answers'] ?? [];

$qm = new QuizManager();
$score = $qm->grade($answers);

// store result
$db = (new DB())->conn();
$stmt = $db->prepare("INSERT INTO results (user_id, score) VALUES (?, ?)");
$stmt->bind_param("ii", $_SESSION['user_id'], $score);
$stmt->execute();

echo json_encode(['status'=>'ok','score'=>$score]);
?>
