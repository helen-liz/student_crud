<?php
class Student {
    private $conn;
    private $table = "students";

    public $id;
    public $name;
    public $email;
    public $course;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (name,email,course) VALUES (:name,:email,:course)"
        );
        return $stmt->execute([
            ':name'=>$this->name,
            ':email'=>$this->email,
            ':course'=>$this->course
        ]);
    }

    public function readPaginated($start, $limit) {
        return $this->conn->query("SELECT * FROM {$this->table} LIMIT $start,$limit");
    }

    public function search($keyword) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE name LIKE :k OR email LIKE :k OR course LIKE :k"
        );
        $k="%$keyword%";
        $stmt->bindParam(':k',$k);
        $stmt->execute();
        return $stmt;
    }

    public function getOne() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$this->id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET name=:name,email=:email,course=:course WHERE id=:id"
        );
        return $stmt->execute([
            ':name'=>$this->name,
            ':email'=>$this->email,
            ':course'=>$this->course,
            ':id'=>$this->id
        ]);
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$this->id]);
    }
}
?>