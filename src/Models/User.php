<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

final class User
{
    public int $id;
    public string $username;
    public string $email;
    public string $password_hash;
    public string $role;
    public string $created_at;

    public static function findByEmail(string $email): ?self
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return self::hydrate($row);
    }

    public static function findById(int $id): ?self
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return self::hydrate($row);
    }

    public function save(): void
    {
        $pdo = Database::getConnection();

        if (isset($this->id)) {
            $statement = $pdo->prepare('UPDATE users SET username = :username, email = :email, password_hash = :password_hash, role = :role WHERE id = :id');
            $statement->execute([
                'username' => $this->username,
                'email' => $this->email,
                'password_hash' => $this->password_hash,
                'role' => $this->role,
                'id' => $this->id,
            ]);
            return;
        }

        $statement = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)');
        $statement->execute([
            'username' => $this->username,
            'email' => $this->email,
            'password_hash' => $this->password_hash,
            'role' => $this->role,
        ]);
        $this->id = (int)$pdo->lastInsertId();
    }

    private static function hydrate(array $row): self
    {
        $user = new self();
        $user->id = (int)$row['id'];
        $user->username = (string)$row['username'];
        $user->email = (string)$row['email'];
        $user->password_hash = (string)$row['password_hash'];
        $user->role = (string)$row['role'];
        $user->created_at = (string)$row['created_at'];

        return $user;
    }
}
