<?php $admin = is_admin(); ?>
<div class="page-head">
    <h1>Комментарии</h1>
    <p class="muted"><?= $admin ? 'Вы администратор: можно редактировать и удалять комментарии.' : 'Таблица доступна только для просмотра. Редактировать её может администратор.' ?></p>
</div>
<?php if (!$comments): ?>
    <p class="empty">Комментариев пока нет.</p>
<?php else: ?>
<div class="table-wrap">
<table class="table">
    <thead><tr><th>ID</th><th>Фото</th><th>Автор</th><th>Текст</th><th>Дата</th><?php if ($admin): ?><th>Действия</th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($comments as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><a href="<?= url('photo/' . $c['photo_id']) ?>"><?= e($c['photo_title'] ?: '№' . $c['photo_id']) ?></a></td>
            <td><?= e($c['author']) ?></td>
            <td class="wide"><?= nl2br(e($c['body'])) ?></td>
            <td><?= fmt_date($c['created_at']) ?></td>
            <?php if ($admin): ?>
                <td class="row-actions">
                    <a class="btn btn-sm" href="<?= url('admin/comments/' . $c['id'] . '/edit') ?>">Изменить</a>
                    <form method="post" action="<?= url('admin/comments/' . $c['id'] . '/delete') ?>" class="inline" data-confirm="Удалить комментарий?">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger btn-sm">Удалить</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
