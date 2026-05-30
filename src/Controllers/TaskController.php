<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\Task;
use App\Services\TaskService;
use App\Services\AuthService;

final class TaskController
{
    private Request $request;
    private TaskService $service;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->service = new TaskService();
    }

    private function ensureAuthenticated(): void
    {
        if (AuthService::userId() === null) {
            Response::redirect('/login');
        }
    }

    public function index(): void
    {
        $this->ensureAuthenticated();

        $filters = [
            'status' => $this->request->get('status'),
            'priority' => $this->request->get('priority'),
            'search' => $this->request->get('search'),
        ];

        $tasks = Task::getByUser((int)AuthService::userId(), $filters);
        View::render('tasks/list.php', ['tasks' => $tasks, 'filters' => $filters]);
    }

    public function create(): void
    {
        $this->ensureAuthenticated();
        View::render('tasks/form.php', ['task' => null, 'errors' => [], 'action' => '/tasks']);
    }

    public function store(): void
    {
        $this->ensureAuthenticated();
        $errors = $this->service->create($this->request->post());

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Response::redirect('/tasks/create');
        }

        Response::redirect('/tasks');
    }

    public function edit(): void
    {
        $this->ensureAuthenticated();
        $id = (int)$this->request->get('id');
        $task = Task::findById($id);

        if ($task === null || $task->user_id !== AuthService::userId()) {
            Response::redirect('/tasks');
        }

        View::render('tasks/form.php', ['task' => $task, 'errors' => [], 'action' => '/tasks/update']);
    }

    public function update(): void
    {
        $this->ensureAuthenticated();
        $id = (int)$this->request->post('id');
        $errors = $this->service->update($id, $this->request->post());

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Response::redirect('/tasks/edit?id=' . $id);
        }

        Response::redirect('/tasks');
    }

    public function delete(): void
    {
        $this->ensureAuthenticated();
        $id = (int)$this->request->post('id');

        $this->service->delete($id);
        Response::redirect('/tasks');
    }

    public function toggleStatus(): void
    {
        $this->ensureAuthenticated();
        $id = (int)$this->request->post('id');
        $success = $this->service->toggleStatus($id);

        if ($this->request->isAjax()) {
            Response::json(['success' => $success]);
        }

        Response::redirect('/tasks');
    }

    public function search(): void
    {
        $this->ensureAuthenticated();
        $filters = [
            'status' => $this->request->get('status'),
            'priority' => $this->request->get('priority'),
            'search' => $this->request->get('q'),
        ];

        $tasks = Task::getByUser((int)AuthService::userId(), $filters);
        $payload = array_map(static function (Task $task): array {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'priority' => $task->priority,
                'status' => $task->status,
                'deadline' => $task->deadline,
                'description' => $task->description,
            ];
        }, $tasks);

        Response::json(['tasks' => $payload]);
    }
}
