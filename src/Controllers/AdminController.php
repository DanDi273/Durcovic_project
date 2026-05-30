<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\AuthService;
use App\Models\User;
use App\Models\Task;

final class AdminController
{
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    private function ensureAdmin(): void
    {
        if (AuthService::userId() === null) {
            Response::redirect('/login');
        }

        $user = User::findById((int)AuthService::userId());
        if ($user === null || $user->role !== 'admin') {
            http_response_code(403);
            echo 'Prístup zakázaný';
            exit;
        }
    }

    public function dashboard(): void
    {
        $this->ensureAdmin();
        $taskCount = count(Task::getByUser((int)AuthService::userId()));
        $users = []; 
        View::render('admin/dashboard.php', ['taskCount' => $taskCount, 'users' => $users]);
    }

    public function users(): void
    {
        $this->ensureAdmin();
        $pdo = \App\Config\Database::getConnection();
        $statement = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC');
        $users = $statement->fetchAll();

        View::render('admin/users.php', ['users' => $users]);
    }

    public function tasks(): void
    {
        $this->ensureAdmin();
        $pdo = \App\Config\Database::getConnection();
        $statement = $pdo->query('SELECT t.id, u.username AS owner, t.title, t.priority, t.status, t.deadline FROM tasks t JOIN users u ON u.id = t.user_id ORDER BY t.created_at DESC');
        $tasks = $statement->fetchAll();

        View::render('admin/tasks.php', ['tasks' => $tasks]);
    }
}
