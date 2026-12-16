<?php
// Для хостинга замени четыре значения на данные своей базы MySQL.
define('DB_HOST', getenv('LR5_DB_HOST') ?: 'localhost');
define('DB_USER', getenv('LR5_DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('LR5_DB_PASSWORD') ?: '');
define('DB_NAME', getenv('LR5_DB_NAME') ?: 'lab5_data');

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(32));

function escape($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$images = [
    'html.svg' => 'HTML', 'css.svg' => 'CSS', 'javascript.svg' => 'JavaScript',
    'php.svg' => 'PHP', 'mysql.svg' => 'MySQL', 'sql.svg' => 'SQL',
    'http.svg' => 'HTTP', 'server.svg' => 'Веб-сервер',
    'browser.svg' => 'Браузер', 'form.svg' => 'HTML-форма'
];

if (!extension_loaded('mysqli')) {
    http_response_code(503);
    exit('Для запуска необходимо включить расширение mysqli в настройках PHP.');
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $mysql = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    $mysql->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit('Не удалось подключиться к MySQL. Проверьте настройки в db.php и запуск сервера базы данных.');
}
