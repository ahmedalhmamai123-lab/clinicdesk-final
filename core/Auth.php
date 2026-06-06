<?php
class Auth {
    public static function login(array $user): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'   => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
        ];
    }

    public static function logout(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '?page=auth&action=login');
        exit;
    }

    public static function check(): bool {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return isset($_SESSION['user']);
    }

    public static function currentUser(): ?array {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['user'] ?? null;
    }

    public static function role(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['user']['role'] ?? '';
    }

    public static function requireRole(string ...$roles): void {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '?page=auth&action=login');
            exit;
        }
        if (!in_array(self::role(), $roles)) {
            header('Location: ' . BASE_URL . '?page=errors&action=403');
            exit;
        }
    }
}