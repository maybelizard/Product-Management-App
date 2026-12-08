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
}