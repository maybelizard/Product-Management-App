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

    public static function getProductFromUser(int $id, int $userId): ?Product {
        $db = Database::getInstance();
        $row = $db->query(
            'SELECT * FROM products WHERE id = :id AND user_id = :user_id', [
                ':id' => $id,
                ':user_id' => $userId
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

    public static function addProduct(array $product, int $userId): void {
        $db = Database::getInstance();
        $db->query(
            'INSERT INTO products (user_id, name, description, price, image, availability_date, in_stock)
            VALUES (:user_id, :name, :description, :price, :image, :availability_date, :in_stock)', [
                ':user_id' => $userId,
                ':name' => $product['name'],
                ':description' => $product['description'] !== '' ? $product['description'] : null,
                ':price' => $product['price'],
                ':image' => $product['image'] !== '' ? $product['image'] : null,
                ':availability_date' => $product['availabilityDate'] !== '' ? $product['availabilityDate'] : null,
                ':in_stock' => $product['inStock'],
            ]
        );
    }

    public static function updateProduct(int $id, array $product, int $userId): void {
        $db = Database::getInstance();
        $db->query(
            'UPDATE products
            SET name = :name,
                description = :description,
                price = :price,
                image = :image,
                availability_date = :availability_date,
                in_stock = :in_stock
            WHERE id = :id AND user_id = :user_id', [
                ':id' => $id,
                ':user_id' => $userId,
                ':name' => $product['name'],
                ':description' => $product['description'] !== '' ? $product['description'] : null,
                ':price' => $product['price'],
                ':image' => $product['image'] !== '' ? $product['image'] : null,
                ':availability_date' => $product['availabilityDate'] !== '' ? $product['availabilityDate'] : null,
                ':in_stock' => $product['inStock'],
            ]
        );
    }

    public static function deleteProduct(int $id, int $userId): bool {
        $db = Database::getInstance();
        $result = $db->query(
            'DELETE FROM products WHERE id = :id AND user_id = :user_id', [
                ':id' => $id,
                ':user_id' => $userId
            ]
        );
        return $result->rowCount() > 0;
    }
}