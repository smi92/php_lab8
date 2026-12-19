<section class="narrow">
    <h1>Регистрация</h1>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('register') ?>" class="form">
        <?= csrf_field() ?>
        <label>Имя <input name="name" maxlength="60" required value="<?= old('name') ?>"></label>
        <label>E-mail <input type="email" name="email" maxlength="120" required value="<?= old('email') ?>"></label>
        <label>Пароль (не короче 6 символов) <input type="password" name="password" minlength="6" required></label>
        <label>Повторите пароль <input type="password" name="password2" minlength="6" required></label>
        <button class="btn">Создать аккаунт</button>
    </form>
    <p class="muted">Уже есть аккаунт? <a href="<?= url('login') ?>">Войти</a></p>
</section>
