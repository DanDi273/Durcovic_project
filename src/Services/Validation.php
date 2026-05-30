<?php

declare(strict_types=1);

namespace App\Services;

final class Validation
{
    public static function validateRegistration(array $data): array
    {
        $errors = [];
        $username = trim((string)($data['username'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');
        $confirm = (string)($data['password_confirm'] ?? '');

        if ($username === '') {
            $errors['username'] = 'Povinné pole používateľské meno.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Zadajte platný e-mail.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Heslo musí mať aspoň 8 znakov.';
        }

        if ($password !== $confirm) {
            $errors['password_confirm'] = 'Heslá sa nezhodujú.';
        }

        return $errors;
    }

    public static function validateLogin(array $data): array
    {
        $errors = [];
        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Zadajte platný e-mail.';
        }

        if ($password === '') {
            $errors['password'] = 'Zadajte heslo.';
        }

        return $errors;
    }

    public static function validateTask(array $data): array
    {
        $errors = [];
        $title = trim((string)($data['title'] ?? ''));
        $deadline = trim((string)($data['deadline'] ?? ''));
        $priority = $data['priority'] ?? '';

        if ($title === '') {
            $errors['title'] = 'Názov úlohy je povinný.';
        }

        if ($priority !== 'low' && $priority !== 'medium' && $priority !== 'high') {
            $errors['priority'] = 'Vyberte platnú prioritu.';
        }

        if ($deadline !== '' && !self::validateDate($deadline)) {
            $errors['deadline'] = 'Zadajte platný dátum deadlinu.';
        }

        return $errors;
    }

    private static function validateDate(string $date): bool
    {
        $parsed = date_create_from_format('Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
