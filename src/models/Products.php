<?php

class Products {
    public static function get(int $page, int $perPage): array {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset', [
                ':limit' => $perPage,
                ':offset' => ($page - 1) * $perPage
            ]
        )->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[] = new Product($row);
        }
        return $result;
    }

    public static function getByUserId(int $userId, int $page, int $perPage): array {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT * FROM products ORDER BY id DESC WHERE user_id = :user_id LIMIT :limit OFFSET :offset', [
                ':user_id' => $userId,
                ':limit' => $perPage,
                ':offset' => ($page - 1) * $perPage
            ]
        )->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[] = new Product($row);
        }
        return $result;
    }

    public static function getProduct(int $id): ?Product {
        $db = Database::getInstance();
        $row = $db->query(
            'SELECT * FROM products WHERE id = :id', [
                ':id' => $id
            ]
        )->fetch(PDO::FETCH_ASSOC);

        return $row ? new Product($row) : null;
    }

    public static function count(): int {
        $db = Database::getInstance();
        $total = $db->query('SELECT COUNT(*) AS total FROM products')->fetch();
        return (int) $total['total'];
    }

    public static function countByUserId(int $userId): int {
        $db = Database::getInstance();
        $total = $db->query(
            'SELECT COUNT(*) AS total FROM products WHERE user_id = :user_id',
            [':user_id' => $userId]
        )->fetch();
        return (int) $total['total'];
    }
}