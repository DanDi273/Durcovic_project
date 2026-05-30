<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

final class Task
{
    public int $id;
    public int $user_id;
    public string $title;
    public ?string $description = null;
    public string $priority = 'medium';
    public string $status = 'todo';
    public ?string $deadline = null;
    public string $created_at;
    public string $updated_at;

    public static function findById(int $id): ?self
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare('SELECT * FROM tasks WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return self::hydrate($row);
    }

    public static function getByUser(int $userId, array $filters = []): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT * FROM tasks WHERE user_id = :user_id';
        $params = ['user_id' => $userId];

        if (!empty($filters['status'])) {
            $sql .= ' AND status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $sql .= ' AND priority = :priority';
            $params['priority'] = $filters['priority'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (title LIKE :search OR description LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY
            CASE priority
                WHEN "high" THEN 1
                WHEN "medium" THEN 2
                WHEN "low" THEN 3
            END,
            deadline IS NULL, deadline ASC,
            created_at DESC';

        $statement = $pdo->prepare($sql);
        $statement->execute($params);

        return array_map(static fn(array $row): self => self::hydrate($row), $statement->fetchAll());
    }

    public function save(): void
    {
        $pdo = Database::getConnection();

        if (isset($this->id)) {
            $statement = $pdo->prepare(
                'UPDATE tasks SET title = :title, description = :description, priority = :priority, status = :status, deadline = :deadline WHERE id = :id'
            );
            $statement->execute([
                'title' => $this->title,
                'description' => $this->description,
                'priority' => $this->priority,
                'status' => $this->status,
                'deadline' => $this->deadline,
                'id' => $this->id,
            ]);
            return;
        }

        $statement = $pdo->prepare(
            'INSERT INTO tasks (user_id, title, description, priority, status, deadline) VALUES (:user_id, :title, :description, :priority, :status, :deadline)'
        );
        $statement->execute([
            'user_id' => $this->user_id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
            'deadline' => $this->deadline,
        ]);
        $this->id = (int)$pdo->lastInsertId();
    }

    public function delete(): void
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $statement->execute(['id' => $this->id]);
    }

    private static function hydrate(array $row): self
    {
        $task = new self();
        $task->id = (int)$row['id'];
        $task->user_id = (int)$row['user_id'];
        $task->title = (string)$row['title'];
        $task->description = $row['description'] !== null ? (string)$row['description'] : null;
        $task->priority = (string)$row['priority'];
        $task->status = (string)$row['status'];
        $task->deadline = $row['deadline'] !== null ? (string)$row['deadline'] : null;
        $task->created_at = (string)$row['created_at'];
        $task->updated_at = (string)$row['updated_at'];
        return $task;
    }
}
