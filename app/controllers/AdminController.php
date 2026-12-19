<?php
/** Просмотр таблиц пользователей и комментариев. Редактирование — только для роли admin. */
class AdminController extends Controller
{
    public function users(): void
    {
        $this->requireLogin();
        $this->render('admin/users', ['title' => 'Пользователи', 'users' => User::all()]);
    }

    public function setRole(string $id): void
    {
        csrf_check();
        $me = $this->requireAdmin();
        $role = $_POST['role'] ?? '';
        if ((int) $id === (int) $me['id']) {
            flash('Нельзя изменить собственную роль.', 'err');
        } elseif (in_array($role, ['user', 'admin'], true) && ($u = User::find((int) $id)) && $u['password_hash']) {
            User::setRole((int) $id, $role);
            flash('Роль обновлена.');
        }
        redirect('admin/users');
    }

    public function deleteUser(string $id): void
    {
        csrf_check();
        $me = $this->requireAdmin();
        if ((int) $id === (int) $me['id']) {
            flash('Нельзя удалить самого себя.', 'err');
        } elseif (User::find((int) $id)) {
            foreach (Photo::byUser((int) $id) as $p) {
                ImageUploader::delete($p['filename']);
            }
            User::delete((int) $id);
            flash('Пользователь и его фотографии удалены.');
        }
        redirect('admin/users');
    }

    public function comments(): void
    {
        $this->requireLogin();
        $this->render('admin/comments', ['title' => 'Комментарии', 'comments' => Comment::all()]);
    }

    public function commentForm(string $id): void
    {
        $this->requireAdmin();
        $c = Comment::find((int) $id) ?? $this->notFound();
        $this->render('admin/comment_edit', ['title' => 'Редактирование комментария', 'comment' => $c, 'errors' => []]);
    }

    public function commentUpdate(string $id): void
    {
        csrf_check();
        $this->requireAdmin();
        $c = Comment::find((int) $id) ?? $this->notFound();
        $author = trim($_POST['author'] ?? '');
        $body   = trim($_POST['body'] ?? '');

        $errors = [];
        if (mb_strlen($author) < 2 || mb_strlen($author) > 60) {
            $errors[] = 'Имя должно содержать от 2 до 60 символов.';
        }
        if ($body === '' || mb_strlen($body) > 2000) {
            $errors[] = 'Текст не должен быть пустым и длиннее 2000 символов.';
        }
        if ($errors) {
            $c['author'] = $author;
            $c['body']   = $body;
            $this->render('admin/comment_edit', ['title' => 'Редактирование комментария', 'comment' => $c, 'errors' => $errors]);
            return;
        }
        Comment::update($c['id'], $author, $body);
        flash('Комментарий обновлён.');
        redirect('admin/comments');
    }

    public function commentDelete(string $id): void
    {
        csrf_check();
        $this->requireAdmin();
        Comment::delete((int) $id);
        flash('Комментарий удалён.');
        redirect('admin/comments');
    }
}
