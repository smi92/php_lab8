<section class="narrow">
    <h1>Атрибуты изображения</h1>
    <img class="preview" src="<?= url('uploads/thumbs/' . $photo['filename']) ?>" alt="<?= e($photo['alt']) ?>">
    <p class="muted">Поисковики используют title и alt, чтобы понять, что изображено на фотографии.</p>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('edit/' . $photo['id']) ?>" class="form">
        <?= csrf_field() ?>
        <label>Название (title)
            <input name="title" maxlength="150" value="<?= e($photo['title']) ?>">
        </label>
        <label>Описание (alt)
            <input name="alt" maxlength="255" required value="<?= e($photo['alt']) ?>">
        </label>
        <div class="actions">
            <button class="btn">Сохранить</button>
            <a class="btn btn-ghost" href="<?= url('photo/' . $photo['id']) ?>">Отмена</a>
        </div>
    </form>
</section>
