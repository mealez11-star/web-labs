<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="container header-content">
        <a class="logo" href="index.php">Иван Сокольников</a>
        <nav aria-label="Главное меню">
            <?php
            $name = 'Обо мне';
            $link = 'index.php';
            $current_page = $page === 'index';
            echo '<a href="' . $link . '"';
            ?><?php
            if ($current_page) {
                echo ' class="selected_menu"';
            }
            echo '>' . $name . '</a>';
            ?>
            <?php
            $name = 'Учёба';
            $link = 'study.php';
            $current_page = $page === 'study';
            echo '<a href="' . $link . '"';
            ?><?php
            if ($current_page) {
                echo ' class="selected_menu"';
            }
            echo '>' . $name . '</a>';
            ?>
            <?php
            $name = 'Увлечения';
            $link = 'hobbies.php';
            $current_page = $page === 'hobbies';
            echo '<a href="' . $link . '"';
            ?><?php
            if ($current_page) {
                echo ' class="selected_menu"';
            }
            echo '>' . $name . '</a>';
            ?>
        </nav>
    </div>
</header>
<main class="container">
