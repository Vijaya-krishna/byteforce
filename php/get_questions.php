<?php
require_once 'QuizManager.php';
header('Content-Type: application/json');
$qm = new QuizManager();
$rows = $qm->getQuestions();
$out = [];
foreach($rows as $r){
    $out[] = [
        'id' => intval($r['id']),
        'question' => $r['question'],
        'option_a' => $r['option_a'],
        'option_b' => $r['option_b'],
        'option_c' => $r['option_c'],
        'option_d' => $r['option_d']
    ];
}
echo json_encode($out);
?>
