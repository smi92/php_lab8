<section class="narrow">
    <h1>Новый пароль</h1>
    <?php show_errors($errors); ?>
    <form method="post" action="<?= url('reset/' . $token) ?>" class="form">
        <?= csrf_field() ?>
        <label>Новый пароль <input type="password" name="password" minlength="6" required></label>
        <label>Повторите пароль <input type="password" name="password2" minlength="6" required></label>
        <button class="btn">Сохранить пароль</button>
    </form>
</section>
