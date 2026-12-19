<section class="narrow">
    <h1>Вход</h1>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('login') ?>" class="form">
        <?= csrf_field() ?>
        <label>E-mail <input type="email" name="email" required value="<?= old('email') ?>"></label>
        <label>Пароль <input type="password" name="password" required></label>
        <button class="btn">Войти</button>
    </form>
    <p class="muted"><a href="<?= url('forgot') ?>">Забыли пароль?</a> · <a href="<?= url('register') ?>">Создать аккаунт</a></p>
</section>
