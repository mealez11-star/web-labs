<?php
require __DIR__ . '/functions.php';
header('Content-Type: text/html; charset=UTF-8');
$text = $_POST['data'] ?? '';
$error = '';
$analysis = null;

if (!is_string($text)) {
    $error = 'Некорректные данные: отправьте текст через форму.';
} elseif ($text === '') {
    $error = 'Нет текста для анализа';
} elseif (preg_match('//u', $text) !== 1) {
    $error = 'Текст должен быть в кодировке UTF-8.';
} else {
    $analysis = test_it($text);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Результаты анализа — ЛР10, Сокольников Иван Николаевич, 251-361</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <img class="logo" src="images/polytech-logo.svg" width="200" height="66" alt="Московский Политех">
        <div class="student">
            <p>Сокольников Иван Николаевич · 251-361</p>
            <p>Лабораторная работа №10</p>
        </div>
    </div>
</header>
<main class="container">
    <div class="intro">
        <p class="eyebrow">Работа со строками в PHP</p>
        <h1>Результаты анализа</h1>
        <p>Статистика текста и частота повторений.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="panel empty-state">
            <p class="error-message"><?= escape($error) ?></p>
            <a class="button" href="index.html">Другой анализ</a>
        </div>
    <?php else: ?>
        <section class="panel" aria-labelledby="source-title">
            <div class="section-heading">
                <h2 id="source-title">Исходный текст</h2>
                <span class="tag">UTF-8</span>
            </div>
            <div class="source-text"><?= escape($text) ?></div>
        </section>

        <section class="panel" aria-labelledby="statistics-title">
            <h2 id="statistics-title">Информация о тексте</h2>
            <table class="summary-table">
                <caption>Общая статистика</caption>
                <thead><tr><th scope="col">Показатель</th><th scope="col">Количество</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Символов, включая пробелы</th><td><?= $analysis['characters'] ?></td></tr>
                    <tr><th scope="row">Букв</th><td><?= $analysis['letters'] ?></td></tr>
                    <tr><th scope="row">Строчных букв</th><td><?= $analysis['lowercase'] ?></td></tr>
                    <tr><th scope="row">Заглавных букв</th><td><?= $analysis['uppercase'] ?></td></tr>
                    <tr><th scope="row">Знаков препинания</th><td><?= $analysis['punctuation'] ?></td></tr>
                    <tr><th scope="row">Цифр</th><td><?= $analysis['digits'] ?></td></tr>
                    <tr><th scope="row">Слов</th><td><?= $analysis['word_count'] ?></td></tr>
                </tbody>
            </table>
            <p class="hint">Количество слов включает повторения. Слово — последовательность букв и/или цифр.</p>
        </section>

        <div class="frequency-grid">
            <section class="panel" aria-labelledby="symbols-title">
                <h2 id="symbols-title">Повторения символов</h2>
                <p class="hint">Без учёта регистра; пробельные символы подписаны.</p>
                <table id="symbols-table">
                    <caption>Частота каждого символа</caption>
                    <thead><tr><th scope="col">Символ</th><th scope="col">Вхождений</th></tr></thead>
                    <tbody>
                        <?php foreach ($analysis['symbols'] as $symbol => $amount): ?>
                            <tr><td class="symbol-cell"><?= escape(symbol_name($symbol)) ?></td><td><?= $amount ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
            <section class="panel" aria-labelledby="words-title">
                <h2 id="words-title">Повторения слов</h2>
                <p class="hint">Без учёта регистра. Порядок: цифры, английский и русский алфавит; ё после е.</p>
                <table id="words-table">
                    <caption>Слова в алфавитном порядке</caption>
                    <thead><tr><th scope="col">Слово</th><th scope="col">Вхождений</th></tr></thead>
                    <tbody>
                        <?php foreach ($analysis['words'] as $word => $amount): ?>
                            <tr><td><?= escape($word) ?></td><td><?= $amount ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (count($analysis['words']) === 0): ?>
                            <tr><td colspan="2">Слов нет</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </div>
        <a class="button" href="index.html">Другой анализ</a>
    <?php endif; ?>
</main>
<footer class="site-footer">
    <div class="footer-inner"><span>ЛР10 · Анализ текста</span><span>PHP · UTF-8</span></div>
</footer>
</body>
</html>
