<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Services\AuthService;

final class AuthController
{
    private Request $request;
    private AuthService $service;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->service = new AuthService();
    }

    public function showLogin(): void
    {
        View::render('auth/login.php', ['errors' => []]);
    }

    public function login(): void
    {
        $errors = $this->service->login($this->request->all());

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Response::redirect('/login');
        }

        Response::redirect('/tasks');
    }

    public function showRegister(): void
    {
        View::render('auth/register.php', ['errors' => []]);
    }

    public function register(): void
    {
        $errors = $this->service->register($this->request->all());

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Response::redirect('/register');
        }

        Response::redirect('/login');
    }

    public function logout(): void
    {
        $this->service->logout();
        Response::redirect('/login');
    }
}
