<?php
$title = 'Вход';
$body_class = 'login-page';
$main_class = 'login-main';
$result = '';
$success = false;
$login = '';
$remember = false;

// Учебные значения для проверки, без базы данных.
$correct_login = 'student';
$correct_password = '12345';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!is_string($login)) $login = '';
    if (!is_string($password)) $password = '';
    $remember = ($_POST['remember'] ?? '') === 'yes';

    if ($login === $correct_login && $password === $correct_password) {
        $result = 'Авторизация прошла успешно!';
        $success = true;
    } else {
        $result = 'Неверный логин или пароль.';
    }
}
include __DIR__ . '/header.php';
?>
<div class="card login-card">
    <a href="index.php">На главную</a>
    <h1>Вход</h1>
    <?php if ($result !== '') { ?>
        <p class="status <?php if ($success) echo 'success'; else echo 'error'; ?>" role="status"><?php echo $result; ?></p>
    <?php } ?>
    <form action="login.php" method="post">
        <label for="login">Логин</label>
        <input type="text" id="login" name="login" autocomplete="username" value="<?php echo htmlspecialchars($login, ENT_QUOTES, 'UTF-8'); ?>" required>
        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
        <label class="checkbox-label"><input type="checkbox" name="remember" value="yes" <?php if ($remember) echo 'checked'; ?>> Запомнить меня</label>
        <button type="submit">Войти</button>
    </form>
    <p class="demo-note">Учебная форма. Используйте тестовые данные.</p>
</div>
<?php include __DIR__ . '/footer.php'; ?>
