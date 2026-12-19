<?php
class Comment
{
    public static function forPhoto(int $photoId): array
    {
        return Database::query('SELECT * FROM comments WHERE photo_id = ? ORDER BY id', [$photoId])->fetchAll();
    }

    public static function add(int $photoId, ?int $userId, string $author, string $body): void
    {
        Database::query('INSERT INTO comments (photo_id, user_id, author, body) VALUES (?, ?, ?, ?)',
            [$photoId, $userId, $author, $body]);
    }

    public static function all(): array
    {
        return Database::query(
            'SELECT c.*, p.title AS photo_title, p.filename
             FROM comments c JOIN photos p ON p.id = c.photo_id ORDER BY c.id DESC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::query('SELECT * FROM comments WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function update(int $id, string $author, string $body): void
    {
        Database::query('UPDATE comments SET author = ?, body = ? WHERE id = ?', [$author, $body, $id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM comments WHERE id = ?', [$id]);
    }
}
