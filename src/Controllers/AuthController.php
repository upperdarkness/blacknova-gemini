<?php

declare(strict_types=1);

namespace BlackNova\Controllers;

use BlackNova\Core\Request;
use BlackNova\Core\Response;
use BlackNova\Services\AuthService;

class AuthController extends Controller
{
    public function showLogin(Request $request): Response
    {
        if ($request->session('user_id')) {
            return $this->redirect('/game');
        }

        return $this->view('auth/login');
    }

    public function login(Request $request): Response
    {
        $username = $request->post('username', '');
        $password = $request->post('password', '');

        $authService = new AuthService($this->db);
        $user = $authService->login($username, $password);

        if ($user) {
            $request->setSession('user_id', $user['id']);
            $request->setSession('username', $user['username']);
            return $this->redirect('/game');
        }

        return $this->view('auth/login', ['error' => 'Invalid credentials']);
    }

    public function showRegister(Request $request): Response
    {
        if ($request->session('user_id')) {
            return $this->redirect('/game');
        }

        return $this->view('auth/register');
    }

    public function register(Request $request): Response
    {
        $username = $request->post('username', '');
        $password = $request->post('password', '');
        $email = $request->post('email', '');

        $authService = new AuthService($this->db);
        $userId = $authService->register($username, $password, $email);

        if ($userId) {
            $request->setSession('user_id', $userId);
            $request->setSession('username', $username);
            return $this->redirect('/game');
        }

        return $this->view('auth/register', ['error' => 'Registration failed']);
    }

    public function logout(Request $request): Response
    {
        session_destroy();
        return $this->redirect('/');
    }
}
