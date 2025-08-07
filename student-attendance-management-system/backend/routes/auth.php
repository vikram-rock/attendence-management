<?php
// This file defines the routes for authentication-related actions.

use Slim\Factory\AppFactory;
use App\Controllers\AuthController;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

// Login route
$app->post('/login', [AuthController::class, 'login']);

// Logout route
$app->post('/logout', [AuthController::class, 'logout']);

$app->run();
?>