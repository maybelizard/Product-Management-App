<?php

class Products {
    public static function get(int $page, int $perPage, string $filter = ''): array {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT * FROM products
            WHERE name LIKE :filter
            ORDER BY id DESC
            LIMIT :limit OFFSET :offset', [
                ':filter' => self::makeFilter($filter),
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

    public static function getByUserId(int $userId, int $page, int $perPage, string $filter = ''): array {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT * FROM products
            WHERE user_id = :user_id AND name LIKE :filter
            ORDER BY id DESC
            LIMIT :limit OFFSET :offset', [
                ':user_id' => $userId,
                ':filter' => self::makeFilter($filter),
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

    public static function count(string $filter = ''): int {
        $db = Database::getInstance();
        $total = $db->query(
            'SELECT COUNT(*) AS total FROM products
            WHERE name LIKE :filter', [
                ':filter' => self::makeFilter($filter)
            ]
        )->fetch();
        return (int) $total['total'];
    }

    public static function countByUserId(int $userId, string $filter = ''): int {
        $db = Database::getInstance();
        $total = $db->query(
            'SELECT COUNT(*) AS total FROM products
            WHERE user_id = :user_id AND name LIKE :filter', [
                ':user_id' => $userId,
                ':filter' => self::makeFilter($filter)
            ]
        )->fetch();
        return (int) $total['total'];
    }

    private static function makeFilter(string $filter): string {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $filter);
        return '%' . $escaped . '%';
    }
}