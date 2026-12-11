<?php
$title = 'Ответ на обращение';
$name = '';
$email = '';
$source = '';
$category = '';
$message = '';
$filename = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $source = $_POST['source'] ?? '';
    $category = $_POST['category'] ?? '';
    $message = $_POST['message'] ?? '';

    // Проверяем, что вместо текста не переданы массивы.
    if (!is_string($name) || !is_string($email) || !is_string($source)
        || !is_string($category) || !is_string($message)) {
        $name = $email = $source = $category = $message = '';
        $errors[] = 'Получены некорректные данные.';
    }
    $name = trim($name);
    $email = trim($email);
    $message = trim($message);

    if ($name === '') $errors[] = 'Введите ФИО.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите правильный email.';
    if ($message === '') $errors[] = 'Введите сообщение.';
    if ($source !== 'internet' && $source !== 'friends') $errors[] = 'Укажите, откуда вы узнали о нас.';
    if ($category !== 'propose' && $category !== 'complaint') $errors[] = 'Выберите тему обращения.';
    if (($_POST['consent'] ?? '') !== 'yes') $errors[] = 'Необходимо согласие на обработку данных.';

    // Файл приходит в $_FILES. По заданию достаточно показать его имя.
    if (isset($_FILES['attachment'])) {
        $file_error = $_FILES['attachment']['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($file_error === UPLOAD_ERR_OK && is_string($_FILES['attachment']['name'])) {
            $filename = $_FILES['attachment']['name'];
        } elseif ($file_error !== UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Не удалось получить файл. Попробуйте выбрать файл меньшего размера.';
        }
    }
} else {
    $errors[] = 'Сначала заполните форму обратной связи.';
}

// GET-параметры вернут три значения в форму. Остальные поля заполняются заново.
$back_link = 'index.php?' . http_build_query([
    'name' => $name,
    'email' => $email,
    'source' => $source
]);
include __DIR__ . '/header.php';
?>
<div class="card response-card">
    <?php if (count($errors) > 0) { ?>
        <h1>Проверьте данные</h1>
        <ul class="error-list">
            <?php foreach ($errors as $error) { ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <h1>Здравствуйте, <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>!</h1>
        <?php if ($category === 'propose') { ?>
            <p>Спасибо за ваше предложение:</p>
        <?php } else { ?>
            <p>Мы рассмотрим вашу жалобу:</p>
        <?php } ?>
        <div class="message-text"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php if ($filename !== '') { ?>
            <p>Вы приложили файл: <strong><?php echo htmlspecialchars($filename, ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <?php } ?>
    <?php } ?>
    <a class="button" href="<?php echo htmlspecialchars($back_link, ENT_QUOTES, 'UTF-8'); ?>">Заполнить снова</a>
</div>
<?php include __DIR__ . '/footer.php'; ?>
