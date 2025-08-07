<?php
require_once '../config/db.php';
require_once '../routes/auth.php';
require_once '../routes/students.php';
require_once '../routes/attendance.php';

// Initialize the application
$method = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];

// Route the request
switch ($requestUri) {
    case '/api/auth/login':
        AuthController::login();
        break;
    case '/api/auth/logout':
        AuthController::logout();
        break;
    case '/api/students':
        if ($method === 'POST') {
            StudentController::addStudent();
        } else {
            StudentController::getStudents();
        }
        break;
    case '/api/attendance':
        if ($method === 'POST') {
            AttendanceController::markAttendance();
        } else {
            AttendanceController::getAttendance();
        }
        break;
    default:
        http_response_code(404);
        echo json_encode(['message' => 'Not Found']);
        break;
}
?>