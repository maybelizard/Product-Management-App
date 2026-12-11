<?php

// TODO: Make User class describe an object and create Users class

class Users {
    public static function addUser(string $username, string $email, string $password): array {
        $db = Database::getInstance();
        try {
            $db->query(
            'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)', [
                ':username' => $username,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {   // duplicate key
                return ['Username or email already exists.'];
            }

            throw $e;
        }
        return [];
    }

    public static function verifyUser(string $username, string $password): ?array {
        $db = Database::getInstance();
        $user = $db->query(
            'SELECT * FROM users WHERE username = :username', [
                ':username' => $username
            ]
        )->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // Remove password from user data
            return $user;
        }
        return null;
    }

    public static function getUserByUsername(string $username): ?array {
        $db = Database::getInstance();
        $user = $db->query(
            'SELECT id, username, email FROM users WHERE username = :username', [
                ':username' => $username
            ]
        )->fetch(PDO::FETCH_ASSOC);

        return $user ?? null;
    }
}