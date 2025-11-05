<?php
require_once 'config.php';
class DB {
    private $conn;
    public function __construct(){
        $cfg = new Config();
        $this->conn = new mysqli($cfg->host, $cfg->user, $cfg->pass, $cfg->db);
        if($this->conn->connect_error){
            die(json_encode(["success"=>false,"msg"=>"DB connect error: ".$this->conn->connect_error]));
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function conn(){ return $this->conn; }
}
?>
