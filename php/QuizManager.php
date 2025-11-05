<?php
require_once 'DB.php';
class QuizManager {
    private $conn;
    public function __construct(){ $this->conn = (new DB())->conn(); }

    public function addQuestion($q,$a,$b,$c,$d,$correct){
        $stmt = $this->conn->prepare("INSERT INTO quiz_questions (question,option_a,option_b,option_c,option_d,correct_answer) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss",$q,$a,$b,$c,$d,$correct);
        return $stmt->execute();
    }

    public function getQuestions(){
        $res = $this->conn->query("SELECT id,question,option_a,option_b,option_c,option_d,correct_answer FROM quiz_questions ORDER BY id ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function grade($answers){ // $answers = [qid => 'A' ...]
        $score = 0;
        foreach($answers as $qid => $sel){
            $stmt = $this->conn->prepare("SELECT correct_answer FROM quiz_questions WHERE id = ?");
            $stmt->bind_param("i",$qid);
            $stmt->execute();
            $r = $stmt->get_result();
            if($row = $r->fetch_assoc()){
                if(strtoupper($row['correct_answer']) === strtoupper($sel)) $score++;
            }
        }
        return $score;
    }
}
?>
