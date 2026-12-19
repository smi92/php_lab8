<?php
class Router
{
    private array $routes = [];

    public function add(string $method, string $pattern, string $handler): void
    {
        $this->routes[] = [$method, '#^' . $pattern . '$#', $handler];
    }

    /** Путь запроса без папки, в которой лежит сайт (работает и в подпапке /lab8/). */
    public static function path(): string
    {
        $uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        $base = base_url();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');
        return $uri === '/index.php' ? '/' : $uri;
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m === $method && preg_match($regex, $path, $matches)) {
                array_shift($matches);
                [$class, $action] = explode('@', $handler);
                (new $class())->$action(...$matches);
                return;
            }
        }
        http_response_code(404);
        View::render('errors/404', ['title' => 'Страница не найдена']);
    }
}
