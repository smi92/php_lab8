<?php
class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->render('auth/login', ['title' => 'Вход', 'errors' => []]);
    }

    public function login(): void
    {
        csrf_check();
        $email = trim($_POST['email'] ?? '');
        $user  = User::findByEmail($email);

        if ($user && $user['password_hash'] && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int) $user['id'];
            flash('Добро пожаловать, ' . $user['name'] . '!');
            redirect('');
        }
        $this->render('auth/login', ['title' => 'Вход', 'errors' => ['Неверный e-mail или пароль.']]);
    }

    public function registerForm(): void
    {
        $this->render('auth/register', ['title' => 'Регистрация', 'errors' => []]);
    }

    public function register(): void
    {
        csrf_check();
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            $errors[] = 'Имя должно содержать от 2 до 60 символов.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный e-mail.';
        } elseif (($u = User::findByEmail($email)) && $u['password_hash']) {
            $errors[] = 'Пользователь с таким e-mail уже зарегистрирован.';
        }
        if (strlen($pass) < 6) {
            $errors[] = 'Пароль должен быть не короче 6 символов.';
        }
        if ($pass !== ($_POST['password2'] ?? '')) {
            $errors[] = 'Пароли не совпадают.';
        }

        if ($errors) {
            $this->render('auth/register', ['title' => 'Регистрация', 'errors' => $errors]);
            return;
        }
        $id = User::register($name, $email, $pass);
        session_regenerate_id(true);
        $_SESSION['uid'] = $id;
        flash('Регистрация прошла успешно.');
        redirect('');
    }

    public function logout(): void
    {
        csrf_check();
        unset($_SESSION['uid']);
        session_regenerate_id(true);
        flash('Вы вышли из аккаунта.');
        redirect('');
    }

    public function forgotForm(): void
    {
        $this->render('auth/forgot', ['title' => 'Восстановление пароля', 'errors' => [], 'sent' => false, 'link' => null]);
    }

    public function forgot(): void
    {
        csrf_check();
        $email = trim($_POST['email'] ?? '');
        $user  = User::findByEmail($email);
        $link  = null;

        if ($user && $user['password_hash']) {
            $token = bin2hex(random_bytes(32));
            User::setResetToken((int) $user['id'], $token);
            $link = abs_url("reset/$token");
            @mail($email, '=?UTF-8?B?' . base64_encode('Восстановление пароля') . '?=',
                "Для смены пароля перейдите по ссылке (действует 1 час):\n$link",
                "Content-Type: text/plain; charset=UTF-8\r\nFrom: no-reply@" . $_SERVER['HTTP_HOST']);
        }
        // Ответ одинаковый, чтобы нельзя было узнать, зарегистрирован ли e-mail.
        $this->render('auth/forgot', [
            'title'  => 'Восстановление пароля',
            'errors' => [],
            'sent'   => true,
            'link'   => config('show_reset_link') ? $link : null,
        ]);
    }

    public function resetForm(string $token): void
    {
        User::findByResetToken($token) ?? $this->invalidToken();
        $this->render('auth/reset', ['title' => 'Новый пароль', 'token' => $token, 'errors' => []]);
    }

    public function reset(string $token): void
    {
        csrf_check();
        $user = User::findByResetToken($token) ?? $this->invalidToken();
        $pass = $_POST['password'] ?? '';
        $errors = [];
        if (strlen($pass) < 6) {
            $errors[] = 'Пароль должен быть не короче 6 символов.';
        }
        if ($pass !== ($_POST['password2'] ?? '')) {
            $errors[] = 'Пароли не совпадают.';
        }
        if ($errors) {
            $this->render('auth/reset', ['title' => 'Новый пароль', 'token' => $token, 'errors' => $errors]);
            return;
        }
        User::updatePassword((int) $user['id'], $pass);
        flash('Пароль изменён. Теперь можно войти.');
        redirect('login');
    }

    private function invalidToken(): never
    {
        flash('Ссылка для восстановления недействительна или устарела.', 'err');
        redirect('forgot');
    }
}
