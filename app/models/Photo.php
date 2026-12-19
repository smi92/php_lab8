<?php
class Photo
{
    private const SELECT = 'SELECT p.*, u.name AS uploader, u.email AS uploader_email
                            FROM photos p JOIN users u ON u.id = p.user_id';

    /** Список для галереи: самые популярные (по числу просмотров) — первыми. */
    public static function popular(): array
    {
        return Database::query(self::SELECT . ' ORDER BY p.views DESC, p.id DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::query(self::SELECT . ' WHERE p.id = ?', [$id])->fetch() ?: null;
    }

    public static function byUser(int $userId): array
    {
        return Database::query('SELECT * FROM photos WHERE user_id = ?', [$userId])->fetchAll();
    }

    public static function create(int $userId, string $filename, string $originalName, string $title, string $alt): int
    {
        Database::query(
            'INSERT INTO photos (user_id, filename, original_name, title, alt) VALUES (?, ?, ?, ?, ?)',
            [$userId, $filename, $originalName, $title, $alt]
        );
        return (int) Database::get()->lastInsertId();
    }

    public static function addView(int $id): void
    {
        Database::query('UPDATE photos SET views = views + 1 WHERE id = ?', [$id]);
    }

    public static function updateMeta(int $id, string $title, string $alt): void
    {
        Database::query('UPDATE photos SET title = ?, alt = ? WHERE id = ?', [$title, $alt, $id]);
    }
}
