<article class="photo-page">
    <h1><?= e($photo['title'] ?: 'Фотография №' . $photo['id']) ?></h1>

    <img class="full" src="<?= url('uploads/' . $photo['filename']) ?>"
         alt="<?= e($photo['alt']) ?>" title="<?= e($photo['title']) ?>">

    <p class="views-line"><strong><?= (int) $photo['views'] ?></strong> просмотров</p>

    <p class="muted">
        Загрузил(а): <?= e($photo['uploader']) ?>, <?= fmt_date($photo['created_at']) ?>
        <?php if ($canEdit): ?>
            · <a href="<?= url('edit/' . $photo['id']) ?>">Изменить title и alt</a>
        <?php endif; ?>
    </p>
    <p class="muted">alt: «<?= e($photo['alt']) ?>»</p>
    <p><a href="<?= url() ?>">← Ко всем фотографиям</a></p>
</article>

<section id="comments" class="comments">
    <h2>Комментарии (<?= count($comments) ?>)</h2>

    <?php if (!$comments): ?>
        <p class="empty">Комментариев пока нет — напишите первый.</p>
    <?php endif; ?>
    <?php foreach ($comments as $c): ?>
        <div class="comment">
            <div class="comment-head"><strong><?= e($c['author']) ?></strong> <span class="muted"><?= fmt_date($c['created_at']) ?></span></div>
            <p><?= nl2br(e($c['body'])) ?></p>
        </div>
    <?php endforeach; ?>

    <h3>Добавить комментарий</h3>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('photo/' . $photo['id'] . '/comment') ?>" class="form">
        <?= csrf_field() ?>
        <label>Ваше имя
            <input name="author" maxlength="60" required value="<?= old('author', current_user()['name'] ?? '') ?>">
        </label>
        <label>Комментарий
            <textarea name="body" rows="4" maxlength="2000" required><?= old('body') ?></textarea>
        </label>
        <button class="btn">Отправить</button>
    </form>
</section>
