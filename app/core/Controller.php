<?php
abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function notFound(): never
    {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Страница не найдена']);
        exit;
    }

    protected function requireLogin(): array
    {
        $user = current_user();
        if (!$user) {
            flash('Войдите, чтобы открыть эту страницу.', 'err');
            redirect('login');
        }
        return $user;
    }

    protected function requireAdmin(): array
    {
        $user = $this->requireLogin();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Нет доступа']);
            exit;
        }
        return $user;
    }
}
