<div class="page-head">
    <h1>Галерея</h1>
    <p class="muted">Сначала самые популярные: порядок задаёт число просмотров.</p>
</div>

<?php if (!$photos): ?>
    <p class="empty">В галерее пока пусто. <a href="<?= url('upload') ?>">Загрузите первую фотографию.</a></p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($photos as $p): ?>
            <a class="tile" href="<?= url('photo/' . $p['id']) ?>">
                <img src="<?= url('uploads/thumbs/' . $p['filename']) ?>"
                     alt="<?= e($p['alt']) ?>" title="<?= e($p['title']) ?>" loading="lazy">
                <span class="tile-info">
                    <span class="tile-title"><?= e($p['title'] ?: 'Без названия') ?></span>
                    <span class="views"><?= (int) $p['views'] ?> просм.</span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
