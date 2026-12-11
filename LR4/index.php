<?php
$title = 'Обратная связь';
// При повторном заполнении эти значения приходят из ссылки.
$name = $_GET['name'] ?? '';
$email = $_GET['email'] ?? '';
$source = $_GET['source'] ?? '';
if (!is_string($name) || !is_string($email) || !is_string($source)) {
    $name = '';
    $email = '';
    $source = '';
}
include __DIR__ . '/header.php';
?>
<div class="card">
    <h1>Обратная связь</h1>
    <p class="description">Заполните форму, чтобы оставить предложение или жалобу.</p>
    <form action="home.php" method="post" enctype="multipart/form-data">
        <div class="form-row">
            <label for="name">ФИО</label>
            <input type="text" id="name" name="name" autocomplete="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="form-row">
            <label for="email">Ваш email</label>
            <input type="email" id="email" name="email" autocomplete="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="form-row">
            <label for="category">Тема обращения</label>
            <select id="category" name="category">
                <option value="propose">Предложение</option>
                <option value="complaint">Жалоба</option>
            </select>
        </div>
        <div class="form-row">
            <label for="message">Сообщение</label>
            <textarea id="message" name="message" rows="6" required></textarea>
        </div>
        <fieldset class="form-row">
            <legend>Откуда узнали о нас?</legend>
            <div class="choices">
                <label><input type="radio" name="source" value="internet" <?php if ($source === 'internet') echo 'checked'; ?> required> Реклама из интернета</label>
                <label><input type="radio" name="source" value="friends" <?php if ($source === 'friends') echo 'checked'; ?>> Рассказали друзья</label>
            </div>
        </fieldset>
        <div class="form-row">
            <label for="attachment">Выбор файла</label>
            <input type="file" id="attachment" name="attachment">
        </div>
        <div class="form-row">
            <label for="consent">Согласие</label>
            <label class="checkbox-label"><input type="checkbox" id="consent" name="consent" value="yes" required> Даю согласие на обработку данных</label>
        </div>
        <div class="form-row button-row">
            <button type="submit">Отправить</button>
        </div>
    </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>
