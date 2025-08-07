<?php
// This file defines the routes for student-related actions, linking to the StudentController methods.

require_once '../controllers/StudentController.php';

$studentController = new StudentController();

// Route to add a new student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $studentController->addStudent($_POST);
}

// Route to update a student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $studentController->updateStudent($_POST);
}

// Route to get all students
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'getAll') {
    $studentController->getAllStudents();
}

// Route to get a single student by ID
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'getById' && isset($_GET['id'])) {
    $studentController->getStudentById($_GET['id']);
}

// Route to delete a student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $studentController->deleteStudent($_POST['id']);
}
?>