<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\User;

final class AuthService
{
    public function register(array $data): array
    {
        $errors = Validation::validateRegistration($data);

        if (!empty($errors)) {
            return $errors;
        }

        if (User::findByEmail((string)$data['email']) !== null) {
            return ['email' => 'Táto e-mailová adresa je už zaregistrovaná.'];
        }

        $user = new User();
        $user->username = trim((string)$data['username']);
        $user->email = trim((string)$data['email']);
        $user->password_hash = password_hash((string)$data['password'], PASSWORD_DEFAULT);
        $user->role = 'user';
        $user->save();

        Session::flash('success', 'Registrácia prebehla úspešne. Prihláste sa.');

        return [];
    }

    public function login(array $data): array
    {
        $errors = Validation::validateLogin($data);

        if (!empty($errors)) {
            return $errors;
        }

        $user = User::findByEmail(trim((string)$data['email']));

        if ($user === null || !password_verify((string)$data['password'], $user->password_hash)) {
            return ['credentials' => 'Neplatné prihlasovacie údaje.'];
        }

        Session::regenerate();
        Session::set('user_id', $user->id);
        Session::set('user', ['id' => $user->id, 'username' => $user->username, 'role' => $user->role]);
        Session::flash('success', 'Ste prihlásený.');

        return [];
    }

    public function logout(): void
    {
        Session::remove('user_id');
        Session::remove('user');
        Session::flash('success', 'Boli ste odhlásený.');
        Session::regenerate();
    }

    public static function userId(): ?int
    {
        return Session::get('user_id');
    }
}
