<?php
require_once 'DB.php';
class User {
    private $conn;
    public function __construct(){ $this->conn = (new DB())->conn(); }

    public function register($username, $password){
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hash);
        return $stmt->execute();
    }

    public function getByUsername($username){
        $stmt = $this->conn->prepare("SELECT id,username,password_hash,suspended FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc();
    }

    public function setSuspended($user_id, $val){
        $stmt = $this->conn->prepare("UPDATE users SET suspended = ? WHERE id = ?");
        $stmt->bind_param("ii", $val, $user_id);
        return $stmt->execute();
    }
}
?>
