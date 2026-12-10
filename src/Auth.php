<?php

class Auth {
    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
    }

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }

    public static function getUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function logout(): void {
        $_SESSION = [];
        session_destroy();
        $params = session_get_cookie_params();
        setcookie('PHPSESSID', '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
}