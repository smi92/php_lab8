<?php
declare(strict_types=1);

// Front controller: единая точка входа для всех страниц (шаблон MVC).
session_start();

spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = __DIR__ . "/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
require __DIR__ . '/app/helpers.php';

$router = new Router();

// Галерея
$router->add('GET',  '/',                     'GalleryController@index');
$router->add('GET',  '/photo/(\d+)',          'GalleryController@show');
$router->add('GET',  '/upload',               'GalleryController@uploadForm');
$router->add('POST', '/upload',               'GalleryController@upload');
$router->add('GET',  '/edit/(\d+)',           'GalleryController@editForm');
$router->add('POST', '/edit/(\d+)',           'GalleryController@edit');
$router->add('POST', '/photo/(\d+)/comment',  'GalleryController@comment');

// Авторизация
$router->add('GET',  '/login',                'AuthController@loginForm');
$router->add('POST', '/login',                'AuthController@login');
$router->add('GET',  '/register',             'AuthController@registerForm');
$router->add('POST', '/register',             'AuthController@register');
$router->add('POST', '/logout',               'AuthController@logout');
$router->add('GET',  '/forgot',               'AuthController@forgotForm');
$router->add('POST', '/forgot',               'AuthController@forgot');
$router->add('GET',  '/reset/([a-f0-9]{64})', 'AuthController@resetForm');
$router->add('POST', '/reset/([a-f0-9]{64})', 'AuthController@reset');

// Таблицы пользователей и комментариев
$router->add('GET',  '/admin/users',                    'AdminController@users');
$router->add('POST', '/admin/users/(\d+)/role',         'AdminController@setRole');
$router->add('POST', '/admin/users/(\d+)/delete',       'AdminController@deleteUser');
$router->add('GET',  '/admin/comments',                 'AdminController@comments');
$router->add('GET',  '/admin/comments/(\d+)/edit',      'AdminController@commentForm');
$router->add('POST', '/admin/comments/(\d+)/edit',      'AdminController@commentUpdate');
$router->add('POST', '/admin/comments/(\d+)/delete',    'AdminController@commentDelete');

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], Router::path());
} catch (Throwable $e) {
    http_response_code(500);
    echo config('debug')
        ? '<pre>' . e((string) $e) . '</pre>'
        : '<h1>Ошибка сервера</h1><p>Проверьте настройки подключения к базе данных в config.php.</p>';
}
