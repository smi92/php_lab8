<?php
class User
{
    public static function find(int $id): ?array
    {
        return Database::query('SELECT * FROM users WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::query('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }

    /** Пользователь, загрузивший фото без регистрации (запись без пароля). */
    public static function guest(string $name, string $email): int
    {
        $existing = self::findByEmail($email);
        if ($existing) {
            return (int) $existing['id'];
        }
        Database::query("INSERT INTO users (name, email, role) VALUES (?, ?, 'guest')", [$name, $email]);
        return (int) Database::get()->lastInsertId();
    }

    public static function countRegistered(): int
    {
        return (int) Database::query('SELECT COUNT(*) FROM users WHERE password_hash IS NOT NULL')->fetchColumn();
    }

    /** Первый зарегистрированный пользователь становится администратором. */
    public static function register(string $name, string $email, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = self::countRegistered() === 0 ? 'admin' : 'user';
        $existing = self::findByEmail($email);

        if ($existing) { // «гость» с таким e-mail становится полноценным пользователем
            Database::query('UPDATE users SET name = ?, password_hash = ?, role = ? WHERE id = ?',
                [$name, $hash, $role, $existing['id']]);
            return (int) $existing['id'];
        }
        Database::query('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [$name, $email, $hash, $role]);
        return (int) Database::get()->lastInsertId();
    }

    public static function setResetToken(int $id, string $token): void
    {
        Database::query('UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?',
            [hash('sha256', $token), $id]);
    }

    public static function findByResetToken(string $token): ?array
    {
        return Database::query(
            'SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()',
            [hash('sha256', $token)]
        )->fetch() ?: null;
    }

    public static function updatePassword(int $id, string $password): void
    {
        Database::query('UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function all(): array
    {
        return Database::query(
            'SELECT u.id, u.name, u.email, u.role, u.created_at,
                    (SELECT COUNT(*) FROM photos   WHERE user_id = u.id) AS photos_count,
                    (SELECT COUNT(*) FROM comments WHERE user_id = u.id) AS comments_count
             FROM users u ORDER BY u.id'
        )->fetchAll();
    }

    public static function setRole(int $id, string $role): void
    {
        Database::query('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM users WHERE id = ?', [$id]);
    }
}
