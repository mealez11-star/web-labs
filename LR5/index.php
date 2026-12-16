<?php
require __DIR__ . '/db.php';
$terms = [];
$error = '';
try {
    $result = $mysql->query('SELECT id, term, definition, image FROM terms ORDER BY id');
    while ($row = $result->fetch_assoc()) {
        $terms[] = $row;
    }
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    $error = 'Не удалось прочитать данные. Проверьте, что database.sql импортирован в выбранную базу.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Словарь веб-технологий — ЛР5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="container header-inner">
        <a class="brand" href="index.php"><span class="brand-mark">W</span> Веб-словарь</a>
        <nav aria-label="Главное меню"><a href="#terms">Термины</a><a href="#gallery">Галерея</a><a href="#add">Добавить</a></nav>
    </div>
</header>
<main class="container">
    <section class="intro">
        <p class="eyebrow">ЛАБОРАТОРНАЯ РАБОТА №5 · PHP + MYSQL</p>
        <h1>Веб-технологии<br><span>в понятных терминах.</span></h1>
        <p class="lead">Небольшой словарь о том, как устроены сайты. Изучай определения и дополняй коллекцию своими терминами.</p>
        <a class="button" href="#add">Добавить термин <span aria-hidden="true">↗</span></a>
        <div class="stats"><strong><?php echo count($terms); ?></strong><span>терминов в словаре</span></div>
    </section>
    <?php if ($error !== '') { ?><p class="notice error" role="alert"><?php echo escape($error); ?></p><?php } ?>
    <section class="section" id="terms">
        <div class="section-title"><div><p class="eyebrow">01 / ОСНОВНЫЕ ПОНЯТИЯ</p><h2>Словарь терминов</h2></div><span class="small-note">От структуры страницы до базы данных</span></div>
        <div class="table-wrap">
            <table>
                <caption class="visually-hidden">Термины веб-разработки и их определения</caption>
                <thead><tr><th scope="col">№</th><th scope="col">Термин</th><th scope="col">Определение</th></tr></thead>
                <tbody>
                <?php foreach ($terms as $index => $item) { ?>
                    <tr><td class="number"><?php echo $index + 1; ?></td><th scope="row"><?php echo escape($item['term']); ?></th><td><?php echo escape($item['definition']); ?></td></tr>
                <?php } ?>
                <?php if (!$terms && $error === '') { ?><tr><td colspan="3">Пока нет терминов. Добавь первый через форму ниже.</td></tr><?php } ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="section" id="gallery">
        <div class="section-title"><div><p class="eyebrow">02 / ВИЗУАЛЬНЫЙ СЛОВАРЬ</p><h2>Технологии в картинках</h2></div><span class="small-note">Наведи курсор на изображение</span></div>
        <div class="gallery">
        <?php foreach ($terms as $item) { ?>
            <figure class="tile">
                <img src="images/<?php echo escape(isset($images[$item['image']]) ? $item['image'] : 'html.svg'); ?>" alt="<?php echo escape($item['term']); ?>" title="<?php echo escape($item['term']); ?>" width="320" height="220" loading="lazy">
                <figcaption><?php echo escape($item['term']); ?></figcaption>
            </figure>
        <?php } ?>
        </div>
    </section>
    <section class="section add-section" id="add">
        <div class="form-intro"><p class="eyebrow">03 / ПОПОЛНИТЬ КОЛЛЕКЦИЮ</p><h2>Знаешь ещё<br>один термин?</h2><p>Заполни форму. Новая запись появится в таблице и галерее.</p></div>
        <form action="add.php" method="post" class="add-form">
            <input type="hidden" name="token" value="<?php echo escape($_SESSION['token']); ?>">
            <label for="term">Название термина</label>
            <input id="term" name="term" type="text" placeholder="Например, API" maxlength="120" required>
            <label for="definition">Определение</label>
            <textarea id="definition" name="definition" rows="4" placeholder="Объясни термин своими словами" maxlength="4000" required></textarea>
            <label for="image">Иллюстрация по теме</label>
            <select id="image" name="image" required>
                <?php foreach ($images as $file => $label) { ?><option value="<?php echo escape($file); ?>"><?php echo escape($label); ?></option><?php } ?>
            </select>
            <button type="submit">Сохранить термин <span aria-hidden="true">↗</span></button>
        </form>
    </section>
</main>
<footer class="footer"><div class="container">Сокольников Иван · 251-361 <span>Основы веб-технологий · ЛР5</span></div></footer>
</body>
</html>
