<?php

class Validator {
    public static function postTooLarge(): bool {
        return empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
    }

    public static function validateInt(int $i): bool {
        return filter_var($i, FILTER_VALIDATE_INT) !== false;
    }

    public static function validateString(string $s): bool {
        return strlen($s) > 0 && strlen($s) <= 255;
    }

    public static function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 255;
    }

    public static function validatePassword(string $password): bool {
        return strlen($password) >= 8 && strlen($password) <= 255;
    }

    public static function validateDescription(string $description): bool {
        return strlen($description) <= 3000;
    }

    public static function validateDate(string $date): bool {
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    public static function validatePrice(string $price): bool {
        return preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price) === 1;
    }

    public static function validateSignup(string $username, string $email, string $password): array {
        $errors = [];
        if (!self::validateString($username)) {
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

    public static function imageErrors(array $file): array {
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return [];
        }

        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            return ['The image is too large (maximum 2 MB).'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['The image could not be uploaded.'];
        }

        if (ImageHandler::detectType($file['tmp_name']) === null) {
            return ['The image must be a JPG, PNG or WebP file.'];
        }

        return [];
    }

    public static function validateProduct(array $data, ?array $image = null): array {
        $errors = [];
        if (!self::validateString($data['name'])) {
            $errors[] = 'Name must be between 1 and 255 characters.';
        }
        if (!self::validateDescription($data['description'])) {
            $errors[] = 'Description can have at most 3000 characters.';
        }
        if (!self::validatePrice($data['price'])) {
            $errors[] = 'Price must be a number between 0 and 99999999.99 with at most 2 decimals.';
        }
        if ($data['availabilityDate'] !== '' && !self::validateDate($data['availabilityDate'])) {
            $errors[] = 'Availability date is not a valid date.';
        }

        if ($image !== null) {
            $errors = array_merge($errors, self::imageErrors($image));
        }

        return $errors;
    }
}