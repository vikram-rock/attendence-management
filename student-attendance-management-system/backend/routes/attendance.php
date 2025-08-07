<?php
// attendance.php

require_once '../controllers/AttendanceController.php';

$attendanceController = new AttendanceController();

// Define routes for attendance-related actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'markAttendance') {
        $attendanceController->markAttendance($_POST);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'viewAttendance') {
        $attendanceController->viewAttendance($_GET);
    }
}
?>