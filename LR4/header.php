<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> | Сокольников Иван, 251-361, ЛР4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $body_class ?? ''; ?>">
<?php if (($body_class ?? '') !== 'login-page') { ?>
<header>
    <div class="container header-content">
        <a class="logo" href="index.php">Иван Сокольников</a>
        <nav aria-label="Главное меню">
            <a href="index.php">Обратная связь</a>
            <a href="login.php">Вход</a>
        </nav>
    </div>
</header>
<?php } ?>
<main class="<?php echo $main_class ?? 'container'; ?>">
