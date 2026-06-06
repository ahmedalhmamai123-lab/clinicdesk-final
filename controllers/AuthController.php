<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {

    public function login(): void {
        if (Auth::check()) {
            redirect(BASE_URL . '?page=dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request. Please try again.');
                redirect(BASE_URL . '?page=auth&action=login');
            }

            $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            $userModel = new UserModel();
            $user      = $userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                setFlash('error', 'Invalid credentials.');
                redirect(BASE_URL . '?page=auth&action=login');
            }

            if (!$user['is_active']) {
                setFlash('error', 'Account suspended. Contact admin.');
                redirect(BASE_URL . '?page=auth&action=login');
            }

            Auth::login($user);
            redirect(BASE_URL . '?page=dashboard');
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                redirect(BASE_URL . '?page=auth&action=login');
            }
        }
        Auth::logout();
    }
}