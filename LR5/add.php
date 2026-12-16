<?php
require __DIR__ . '/db.php';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    $errors[] = 'Для добавления термина сначала заполните форму.';
} else {
    $term = $_POST['term'] ?? '';
    $definition = $_POST['definition'] ?? '';
    $image = $_POST['image'] ?? '';
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        $errors[] = 'Обновите страницу с формой и попробуйте ещё раз.';
    }
    if (!is_string($term) || !is_string($definition) || !is_string($image)) {
        $errors[] = 'Получены некорректные данные.';
    } else {
        $term = trim($term);
        $definition = trim($definition);
        if (!preg_match('/\A.{1,120}\z/us', $term)) $errors[] = 'Введите название длиной от 1 до 120 символов.';
        if (!preg_match('/\A.{1,4000}\z/us', $definition)) $errors[] = 'Введите определение длиной от 1 до 4000 символов.';
        if (!isset($images[$image])) $errors[] = 'Выберите изображение из списка.';
    }

    if (!$errors) {
        try {
            // Данные передаются отдельно от текста SQL-запроса.
            $statement = $mysql->prepare('INSERT INTO terms (term, definition, image) VALUES (?, ?, ?)');
            $statement->bind_param('sss', $term, $definition, $image);
            $statement->execute();
            $statement->close();
            $success = true;
            $_SESSION['token'] = bin2hex(random_bytes(32));
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            $errors[] = 'Не удалось сохранить термин. Попробуйте позже.';
        }
    } else {
        http_response_code(400);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Добавление термина — ЛР5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="result-page">
<main class="result-card">
    <a class="brand" href="index.php"><span class="brand-mark">W</span> Веб-словарь</a>
    <?php if ($success) { ?>
        <div class="status-icon" aria-hidden="true">✓</div>
        <p class="eyebrow">КОЛЛЕКЦИЯ ПОПОЛНЕНА</p>
        <h1>Термин добавлен</h1>
        <p>«<?php echo escape($term); ?>» сохранён в базе данных. Он уже появился в словаре и галерее.</p>
        <a class="button" href="index.php#terms">Посмотреть в словаре →</a>
    <?php } else { ?>
        <p class="eyebrow">ПРОВЕРЬ ДАННЫЕ</p>
        <h1>Не удалось добавить термин</h1>
        <ul class="errors"><?php foreach ($errors as $error) { ?><li><?php echo escape($error); ?></li><?php } ?></ul>
        <a class="button" href="index.php#add">Вернуться к форме →</a>
    <?php } ?>
</main>
</body>
</html>
