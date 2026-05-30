<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Controllers\AdminController;

Session::start();

$request = new Request();
$router = new Router($request);

$router->get('/', [TaskController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/tasks', [TaskController::class, 'index']);
$router->get('/tasks/create', [TaskController::class, 'create']);
$router->post('/tasks', [TaskController::class, 'store']);
$router->get('/tasks/edit', [TaskController::class, 'edit']);
$router->post('/tasks/update', [TaskController::class, 'update']);
$router->post('/tasks/delete', [TaskController::class, 'delete']);
$router->post('/tasks/toggle', [TaskController::class, 'toggleStatus']);
$router->get('/tasks/search', [TaskController::class, 'search']);

$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/tasks', [AdminController::class, 'tasks']);

$router->dispatch();
