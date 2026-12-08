<?php

class Validator {
    public static function validateUsername(string $username): bool {
        return strlen($username) > 0 && strlen($username) <= 255;
    }

    public static function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) and strlen($email) <= 255;
    }

    public static function validatePassword(string $password): bool {
        return strlen($password) >= 8 and strlen($password) <= 255;
    }

    public static function validateSignup(string $username, string $email, string $password): array {
        $errors = [];
        if (!self::validateUsername($username)) {
            $errors[] = 'Username must be between 1 and 255 characters.';
        }
        if (!self::validateEmail($email)) {
            $errors[] = 'Email must be a valid email address and between 1 and 255 characters.';
        }
        if (!self::validatePassword($password)) {
            $errors[] = 'Password must be between 8 and 255 characters.';
        }
        return $errors;
    }
}