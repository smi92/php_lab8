<?php
function config(string $key)
{
    static $cfg = null;
    $cfg ??= require dirname(__DIR__) . '/config.php';
    return $cfg[$key] ?? null;
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function abs_url(string $path = ''): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . url($path);
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function flash(?string $msg = null, string $type = 'ok'): array
{
    if ($msg !== null) {
        $_SESSION['flash'][] = [$type, $msg];
        return [];
    }
    $all = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $all;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Сессия устарела. Вернитесь назад, обновите страницу и повторите действие.');
    }
}

function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = isset($_SESSION['uid']) ? User::find((int) $_SESSION['uid']) : null;
        if (!$user) {
            unset($_SESSION['uid']);
        }
    }
    return $user;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function show_errors(array $errors): void
{
    if (!$errors) {
        return;
    }
    echo '<ul class="errors">';
    foreach ($errors as $err) {
        echo '<li>' . e($err) . '</li>';
    }
    echo '</ul>';
}

function fmt_date(string $ts): string
{
    return date('d.m.Y H:i', strtotime($ts));
}
