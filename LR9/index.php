<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ЛР9, вариант 8 — Сокольников Иван Николаевич, 251-361</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <img class="logo" src="images/polytech-logo.svg" alt="Московский Политех" width="200" height="66">
        <div class="student">
            <p>Сокольников Иван Николаевич · 251-361</p>
            <p>Лабораторная работа №9 · Вариант 8</p>
        </div>
    </div>
</header>
<main class="container">
<?php
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$types = [
    'A' => 'Простая текстовая верстка',
    'B' => 'Маркированный список',
    'C' => 'Нумерованный список',
    'D' => 'Табличная верстка',
    'E' => 'Блочная верстка'
];
$loops = ['for' => 'for', 'while' => 'while', 'do' => 'do…while'];

// Из адресной строки принимаются только известные варианты.
if (isset($_GET['type']) && is_string($_GET['type']) && isset($types[$_GET['type']])) {
    $type = $_GET['type'];
}
if (isset($_GET['loop']) && is_string($_GET['loop']) && isset($loops[$_GET['loop']])) {
    $loop = $_GET['loop'];
}

$result = tabulate($start_value, $encounting, $step, $min_value, $max_value, $loop);
$rows = $result['rows'];
$values = [];
foreach ($rows as $row) {
    if ($row['value'] !== 'error') {
        $values[] = $row['value'];
    }
}
$total = count($rows);
$valid_count = count($values);
$error_count = $total - $valid_count;
?>
    <div class="intro">
        <p class="eyebrow">Циклы и условия в PHP</p>
        <h1>Табулирование функции</h1>
        <p>Вычисление значений кусочной функции с заданным шагом.</p>
    </div>

    <section class="formula-panel" aria-labelledby="formula-title">
        <div>
            <h2 id="formula-title">Функция варианта 8</h2>
            <p class="muted">При x = 16 знаменатель равен нулю: выводится error.</p>
        </div>
        <div class="formula">
            <p><strong>f(x) = 7x + 18</strong><span>x ≤ 10</span></p>
            <p><strong>f(x) = (x − 17) / (8 − 0.5x)</strong><span>10 &lt; x &lt; 20</span></p>
            <p><strong>f(x) = (x + 4)(x − 7)</strong><span>x ≥ 20</span></p>
        </div>
    </section>

    <section class="settings" aria-labelledby="settings-title">
        <h2 id="settings-title">Параметры расчёта</h2>
        <dl class="parameters">
            <div><dt>Начало</dt><dd><?= formatArgument($start_value) ?></dd></div>
            <div><dt>Шаг</dt><dd><?= formatArgument($step) ?></dd></div>
            <div><dt>Максимум строк</dt><dd><?= $encounting ?></dd></div>
            <div><dt>Диапазон f(x)</dt><dd>[<?= formatArgument($min_value) ?>; <?= formatArgument($max_value) ?>)</dd></div>
        </dl>
        <form method="get" action="index.php" class="controls">
            <div>
                <label for="type">Способ вывода</label>
                <select id="type" name="type">
                    <?php foreach ($types as $code => $name): ?>
                        <option value="<?= $code ?>"<?= $type === $code ? ' selected' : '' ?>><?= $code ?> — <?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="loop">Цикл</label>
                <select id="loop" name="loop">
                    <?php foreach ($loops as $code => $name): ?>
                        <option value="<?= $code ?>"<?= $loop === $code ? ' selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit">Показать результат</button>
        </form>
    </section>

    <section class="results" aria-labelledby="results-title">
        <div class="section-heading">
            <h2 id="results-title">Результаты вычислений</h2>
            <p><?= $total ?> строк · цикл <?= $loops[$loop] ?></p>
        </div>
        <?php if ($result['stopped']): ?>
            <p class="notice">Расчёт остановлен: при x = <?= formatArgument($rows[$total - 1]['x']) ?> значение функции вышло из диапазона [<?= formatArgument($min_value) ?>; <?= formatArgument($max_value) ?>). Эта строка включена в результат.</p>
        <?php endif; ?>
        <?php
        switch ($type) {
            case 'A':
                foreach ($rows as $i => $row) {
                    if ($i > 0) {
                        echo '<br>';
                    }
                    echo 'f(' . formatArgument($row['x']) . ')=' . formatValue($row['value']);
                }
                break;
            case 'B':
            case 'C':
                $tag = $type === 'B' ? 'ul' : 'ol';
                echo '<' . $tag . ' class="value-list">';
                foreach ($rows as $row) {
                    echo '<li>f(' . formatArgument($row['x']) . ')=' . formatValue($row['value']) . '</li>';
                }
                echo '</' . $tag . '>';
                break;
            case 'D':
                echo '<table><caption>Аргументы и значения функции</caption>';
                echo '<thead><tr><th scope="col">№</th><th scope="col">x</th><th scope="col">f(x)</th></tr></thead><tbody>';
                foreach ($rows as $i => $row) {
                    echo '<tr><td>' . ($i + 1) . '</td><td>' . formatArgument($row['x']) . '</td><td>' . formatValue($row['value']) . '</td></tr>';
                }
                echo '</tbody></table>';
                break;
            case 'E':
                echo '<div class="value-blocks">';
                foreach ($rows as $row) {
                    echo '<div class="value-block">f(' . formatArgument($row['x']) . ')=' . formatValue($row['value']) . '</div>';
                }
                echo '</div>';
                break;
        }
        ?>
    </section>

    <section class="statistics" aria-labelledby="statistics-title">
        <h2 id="statistics-title">Статистика</h2>
        <p>Учтено числовых значений: <?= $valid_count ?>. Ошибок деления на ноль: <?= $error_count ?>. Строки error в статистику не входят.</p>
        <?php if ($valid_count > 0): ?>
            <dl class="stat-grid">
                <div><dt>Минимум</dt><dd><?= formatNumber(min($values)) ?></dd></div>
                <div><dt>Максимум</dt><dd><?= formatNumber(max($values)) ?></dd></div>
                <div><dt>Среднее</dt><dd><?= formatNumber(array_sum($values) / $valid_count) ?></dd></div>
                <div><dt>Сумма</dt><dd><?= formatNumber(array_sum($values)) ?></dd></div>
            </dl>
        <?php else: ?>
            <p>Нет числовых значений для расчёта статистики.</p>
        <?php endif; ?>
    </section>
</main>
<footer class="site-footer">
    <div class="footer-inner"><span>ЛР9 · Вариант 8</span><span>Тип <?= $type ?> — <?= $types[$type] ?></span></div>
</footer>
</body>
</html>
