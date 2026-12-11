<?php

class ImageHandler {
    private const IMAGE_DIR = __DIR__ . '/../public/images/';
    private const URL = '/images/';

    const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public static function detectType(string $tmpPath): ?string {
        $info = @getimagesize($tmpPath);
        $type = $info['mime'] ?? null;

        return isset(self::ALLOWED_TYPES[$type]) ? $type : null;
    }

    public static function add(int $productId, array $file): string {
        $type = self::detectType($file['tmp_name']);

        if ($type === null) {
            throw new RuntimeException('The file is not a valid image.');
        }

        $folder = self::folder($productId);

        if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
            throw new RuntimeException('Could not create the image folder.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$type];

        if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
            throw new RuntimeException('Could not save the image.');
        }

        return $filename;
    }

    public static function update(int $productId, array $file, ?string $oldFilename): string {
        $newFilename = self::add($productId, $file);

        if ($oldFilename !== null && $oldFilename !== '') {
            self::deleteFile($productId, $oldFilename);
        }

        return $newFilename;
    }

    public static function delete(int $productId): void{
        $folder = self::folder($productId);

        if (!is_dir($folder)) {
            return;
        }

        foreach (glob($folder . '*') ?: [] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        rmdir($folder);
    }

    public static function get(int $productId, ?string $filename): ?string {
        if ($filename === null || $filename === '') {
            return null;
        }

        $filename = basename($filename);

        return is_file(self::folder($productId) . $filename)
            ? self::URL . $productId . '/' . $filename
            : null;
    }

    private static function deleteFile(int $productId, string $filename): void {
        $path = self::folder($productId) . basename($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }

    private static function folder(int $productId): string {
        return self::IMAGE_DIR . $productId . '/';
    }
}