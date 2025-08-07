<?php
class AttendanceController {
    private $attendanceModel;

    public function __construct() {
        require_once '../models/Attendance.php';
        $this->attendanceModel = new Attendance();
    }

    public function markAttendance($studentId, $date, $status) {
        return $this->attendanceModel->markAttendance($studentId, $date, $status);
    }

    public function getAttendance($studentId) {
        return $this->attendanceModel->getAttendance($studentId);
    }

    public function getAllAttendance() {
        return $this->attendanceModel->getAllAttendance();
    }
}
?>