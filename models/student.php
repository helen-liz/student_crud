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
        $query = "INSERT INTO {$this->table} (name, email, course)
                  VALUES (:name, :email, :course)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':course', $this->course);

        return $stmt->execute();
    }

    public function read() {
        return $this->conn->query("SELECT * FROM {$this->table}");
    }

    public function search($keyword) {
        $query = "SELECT * FROM {$this->table}
                  WHERE name LIKE :k OR email LIKE :k OR course LIKE :k";
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':k', $keyword);
        $stmt->execute();
        return $stmt;
    }

    public function getOne() {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE id=? LIMIT 1"
        );
        $stmt->execute([$this->id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE {$this->table}
                  SET name=:name, email=:email, course=:course
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':course', $this->course);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    public function delete() {
        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id=?"
        );
        return $stmt->execute([$this->id]);
    }
}
?>