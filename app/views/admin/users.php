<?php $admin = is_admin(); $me = current_user(); ?>
<div class="page-head">
    <h1>Пользователи</h1>
    <p class="muted"><?= $admin ? 'Вы администратор: можно менять роли и удалять пользователей.' : 'Таблица доступна только для просмотра. Редактировать её может администратор.' ?></p>
</div>
<div class="table-wrap">
<table class="table">
    <thead><tr><th>ID</th><th>Имя</th><th>E-mail</th><th>Роль</th><th>Фото</th><th>Комментарии</th><th>Создан</th><?php if ($admin): ?><th>Действия</th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['role']) ?></td>
            <td><?= $u['photos_count'] ?></td>
            <td><?= $u['comments_count'] ?></td>
            <td><?= fmt_date($u['created_at']) ?></td>
            <?php if ($admin): ?>
                <td class="row-actions">
                    <?php if ($u['role'] !== 'guest' && (int) $u['id'] !== (int) $me['id']): ?>
                        <form method="post" action="<?= url('admin/users/' . $u['id'] . '/role') ?>" class="inline">
                            <?= csrf_field() ?>
                            <select name="role">
                                <option value="user"  <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button class="btn btn-sm">Сохранить</button>
                        </form>
                    <?php endif; ?>
                    <?php if ((int) $u['id'] !== (int) $me['id']): ?>
                        <form method="post" action="<?= url('admin/users/' . $u['id'] . '/delete') ?>" class="inline"
                              data-confirm="Удалить пользователя вместе с его фотографиями?">
                            <?= csrf_field() ?>
                            <button class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    <?php endif; ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
