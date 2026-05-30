<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\Task;

final class TaskService
{
    public function create(array $data): array
    {
        $errors = Validation::validateTask($data);
        if (!empty($errors)) {
            return $errors;
        }

        $task = new Task();
        $task->user_id = (int)Session::get('user_id');
        $task->title = trim((string)$data['title']);
        $task->description = trim((string)$data['description']);
        $task->priority = $data['priority'] ?? 'medium';
        $task->status = 'todo';
        $task->deadline = $data['deadline'] !== '' ? $data['deadline'] : null;
        $task->save();

        Session::flash('success', 'Úloha bola pridaná.');
        return [];
    }

    public function update(int $id, array $data): array
    {
        $errors = Validation::validateTask($data);
        if (!empty($errors)) {
            return $errors;
        }

        $task = Task::findById($id);
        if ($task === null || $task->user_id !== (int)Session::get('user_id')) {
            return ['unauthorized' => 'Nemáte oprávnenie upraviť túto úlohu.'];
        }

        $task->title = trim((string)$data['title']);
        $task->description = trim((string)$data['description']);
        $task->priority = $data['priority'] ?? 'medium';
        $task->status = $data['status'] ?? 'todo';
        $task->deadline = $data['deadline'] !== '' ? $data['deadline'] : null;
        $task->save();

        Session::flash('success', 'Úloha bola aktualizovaná.');
        return [];
    }

    public function delete(int $id): bool
    {
        $task = Task::findById($id);
        if ($task === null || $task->user_id !== (int)Session::get('user_id')) {
            return false;
        }

        $task->delete();
        Session::flash('success', 'Úloha bola odstránená.');
        return true;
    }

    public function toggleStatus(int $id): bool
    {
        $task = Task::findById($id);
        if ($task === null || $task->user_id !== (int)Session::get('user_id')) {
            return false;
        }

        $task->status = $task->status === 'done' ? 'todo' : 'done';
        $task->save();
        Session::flash('success', 'Stav úlohy bol zmenený.');
        return true;
    }
}
