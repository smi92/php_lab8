<?php
class View
{
    public static function render(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . "/views/$view.php";
        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require dirname(__DIR__) . '/views/layout/main.php';
    }
}
