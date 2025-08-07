<?php

class Attendance {
    private $conn;
    private $table_name = "attendance";

    public $id;
    public $student_id;
    public $date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function markAttendance() {
        $query = "INSERT INTO " . $this->table_name . " (student_id, date, status) VALUES (:student_id, :date, :status)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_id', $this->student_id);
        $stmt->bindParam(':date', $this->date);
        $stmt->bindParam(':status', $this->status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getAttendanceByStudent($student_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE student_id = :student_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt;
    }

    public function getAllAttendance() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}

?>