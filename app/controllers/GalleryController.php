<?php
class GalleryController extends Controller
{
    public function index(): void
    {
        $this->render('gallery/index', ['title' => 'Галерея', 'photos' => Photo::popular()]);
    }

    public function show(string $id): void
    {
        $photo = Photo::find((int) $id) ?? $this->notFound();
        Photo::addView($photo['id']);
        $photo['views']++;

        $this->render('gallery/show', [
            'title'    => $photo['title'] ?: 'Фотография №' . $photo['id'],
            'photo'    => $photo,
            'comments' => Comment::forPhoto($photo['id']),
            'canEdit'  => $this->canEdit($photo),
            'errors'   => [],
        ]);
    }

    public function uploadForm(): void
    {
        $this->render('gallery/upload', ['title' => 'Загрузка фотографии', 'errors' => []]);
    }

    public function upload(): void
    {
        csrf_check();
        $errors = [];
        $user   = current_user();
        $title  = trim($_POST['title'] ?? '');
        $alt    = trim($_POST['alt'] ?? '');
        $name   = $user['name'] ?? trim($_POST['name'] ?? '');
        $email  = $user['email'] ?? trim($_POST['email'] ?? '');

        if (!$user) {
            if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
                $errors[] = 'Имя должно содержать от 2 до 60 символов.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Введите корректный e-mail.';
            }
        }
        if (mb_strlen($title) > 150 || mb_strlen($alt) > 255) {
            $errors[] = 'Название — до 150 символов, описание (alt) — до 255.';
        }

        if (!$errors) {
            try {
                $filename = ImageUploader::save($_FILES['photo'] ?? []);
                $userId   = $user ? (int) $user['id'] : User::guest($name, $email);
                $original = mb_substr(basename($_FILES['photo']['name']), 0, 255);
                $alt      = $alt !== '' ? $alt : ($title !== '' ? $title : pathinfo($original, PATHINFO_FILENAME));

                $id = Photo::create($userId, $filename, $original, $title, $alt);
                $_SESSION['my_photos'][] = $id; // автор может отредактировать title/alt сразу после загрузки
                flash('Фотография загружена. Проверьте название и описание — они нужны для SEO.');
                redirect("edit/$id");
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $this->render('gallery/upload', ['title' => 'Загрузка фотографии', 'errors' => $errors]);
    }

    public function editForm(string $id): void
    {
        $photo = Photo::find((int) $id) ?? $this->notFound();
        $this->guardEdit($photo);
        $this->render('gallery/edit', ['title' => 'Редактирование', 'photo' => $photo, 'errors' => []]);
    }

    public function edit(string $id): void
    {
        csrf_check();
        $photo = Photo::find((int) $id) ?? $this->notFound();
        $this->guardEdit($photo);

        $title = trim($_POST['title'] ?? '');
        $alt   = trim($_POST['alt'] ?? '');
        $errors = [];
        if (mb_strlen($title) > 150) {
            $errors[] = 'Название (title) — не длиннее 150 символов.';
        }
        if ($alt === '' || mb_strlen($alt) > 255) {
            $errors[] = 'Описание (alt) обязательно, до 255 символов.';
        }
        if ($errors) {
            $photo['title'] = $title;
            $photo['alt']   = $alt;
            $this->render('gallery/edit', ['title' => 'Редактирование', 'photo' => $photo, 'errors' => $errors]);
            return;
        }
        Photo::updateMeta($photo['id'], $title, $alt);
        flash('Атрибуты title и alt сохранены.');
        redirect('photo/' . $photo['id']);
    }

    public function comment(string $id): void
    {
        csrf_check();
        $photo  = Photo::find((int) $id) ?? $this->notFound();
        $user   = current_user();
        $author = trim($_POST['author'] ?? ($user['name'] ?? ''));
        $body   = trim($_POST['body'] ?? '');

        $errors = [];
        if (mb_strlen($author) < 2 || mb_strlen($author) > 60) {
            $errors[] = 'Имя должно содержать от 2 до 60 символов.';
        }
        if ($body === '' || mb_strlen($body) > 2000) {
            $errors[] = 'Комментарий не должен быть пустым и длиннее 2000 символов.';
        }
        if ($errors) {
            $this->render('gallery/show', [
                'title'    => $photo['title'] ?: 'Фотография №' . $photo['id'],
                'photo'    => $photo,
                'comments' => Comment::forPhoto($photo['id']),
                'canEdit'  => $this->canEdit($photo),
                'errors'   => $errors,
            ]);
            return;
        }
        Comment::add($photo['id'], $user['id'] ?? null, $author, $body);
        flash('Комментарий добавлен.');
        redirect('photo/' . $photo['id'] . '#comments');
    }

    private function canEdit(array $photo): bool
    {
        $user = current_user();
        return is_admin()
            || ($user && (int) $user['id'] === (int) $photo['user_id'])
            || in_array($photo['id'], $_SESSION['my_photos'] ?? [], true);
    }

    private function guardEdit(array $photo): void
    {
        if (!$this->canEdit($photo)) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Нет доступа']);
            exit;
        }
    }
}
