<section class="narrow">
    <h1>Восстановление пароля</h1>
    <?php if ($sent): ?>
        <p>Если такой e-mail зарегистрирован, мы отправили на него ссылку для смены пароля. Она действует 1 час.</p>
        <?php if ($link): ?>
            <div class="flash info">
                Демо-режим: почта на хостинге может не работать, поэтому ссылка показана здесь:<br>
                <a href="<?= e($link) ?>"><?= e($link) ?></a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <?php show_errors($errors); ?>
        <form method="post" action="<?= url('forgot') ?>" class="form">
            <?= csrf_field() ?>
            <label>E-mail, указанный при регистрации <input type="email" name="email" required></label>
            <button class="btn">Получить ссылку</button>
        </form>
    <?php endif; ?>
    <p class="muted"><a href="<?= url('login') ?>">Вернуться ко входу</a></p>
</section>
