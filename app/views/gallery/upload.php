<section class="narrow">
    <h1>Загрузка фотографии</h1>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('upload') ?>" enctype="multipart/form-data" class="form" id="upload-form">
        <?= csrf_field() ?>

        <label>Изображение (JPG, PNG, GIF, WebP, до <?= round(config('upload_max') / 1048576) ?> МБ)
            <input type="file" name="photo" id="photo-input" accept="image/jpeg,image/png,image/gif,image/webp" required>
        </label>
        <img id="preview" class="preview" alt="" hidden>

        <?php if (!current_user()): ?>
            <fieldset>
                <legend>Кто загружает</legend>
                <label>Имя
                    <input name="name" maxlength="60" required value="<?= old('name') ?>">
                </label>
                <label>E-mail
                    <input type="email" name="email" maxlength="120" required value="<?= old('email') ?>">
                </label>
            </fieldset>
        <?php else: ?>
            <p class="muted">Фото будет загружено от имени <?= e(current_user()['name']) ?>.</p>
        <?php endif; ?>

        <label>Название (title)
            <input name="title" maxlength="150" value="<?= old('title') ?>">
        </label>
        <label>Описание для поисковиков (alt)
            <input name="alt" maxlength="255" value="<?= old('alt') ?>">
        </label>
        <button class="btn">Загрузить</button>
    </form>
</section>
