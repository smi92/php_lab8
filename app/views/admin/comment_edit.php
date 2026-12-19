<section class="narrow">
    <h1>Редактирование комментария</h1>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('admin/comments/' . $comment['id'] . '/edit') ?>" class="form">
        <?= csrf_field() ?>
        <label>Автор <input name="author" maxlength="60" required value="<?= e($comment['author']) ?>"></label>
        <label>Текст <textarea name="body" rows="5" maxlength="2000" required><?= e($comment['body']) ?></textarea></label>
        <div class="actions">
            <button class="btn">Сохранить</button>
            <a class="btn btn-ghost" href="<?= url('admin/comments') ?>">Отмена</a>
        </div>
    </form>
</section>
