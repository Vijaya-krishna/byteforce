<?php
require_once 'DB.php';
header('Content-Type: application/json');
$body = json_decode(file_get_contents('php://input'), true);
$user_id = intval($body['user_id'] ?? 0);
if($user_id <= 0){ echo json_encode(['status'=>'error','msg'=>'no user']); exit; }

$db = (new DB())->conn();
// ensure row exists
$stmt = $db->prepare("INSERT INTO fouls (user_id,foul_count) VALUES (?,0) ON DUPLICATE KEY UPDATE user_id=user_id");
$stmt->bind_param("i",$user_id); $stmt->execute();
// increment
$stmt = $db->prepare("UPDATE fouls SET foul_count = foul_count + 1, last_foul = NOW() WHERE user_id = ?");
$stmt->bind_param("i",$user_id); $stmt->execute();
// get count
$stmt = $db->prepare("SELECT foul_count FROM fouls WHERE user_id = ?");
$stmt->bind_param("i",$user_id); $stmt->execute(); $r = $stmt->get_result(); $row = $r->fetch_assoc();
$count = intval($row['foul_count'] ?? 0);
if($count >= 3){
    $stmt = $db->prepare("UPDATE users SET suspended = 1 WHERE id = ?");
    $stmt->bind_param("i",$user_id); $stmt->execute();
    echo json_encode(['status'=>'suspended','count'=>$count]);
}else{
    echo json_encode(['status'=>'warning','count'=>$count]);
}
?>
