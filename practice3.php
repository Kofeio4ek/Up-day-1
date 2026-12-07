<?php
// ПРАКТИЧЕСКАЯ РАБОТА №3
// Тема: PHP в HTML-страницах, обработка форм (GET и POST)

// ---------- Задание 2: обработка анкеты (метод POST) ----------
$languages = ["PHP", "Python", "JavaScript", "C++"];
$errors  = [];
$success = false;

$fio  = "";
$age  = "";
$lang = "";
$sent = isset($_POST["send"]);

if ($sent) {
    $fio  = trim($_POST["fio"] ?? "");
    $age  = trim($_POST["age"] ?? "");
    $lang = $_POST["lang"] ?? "";

    if ($fio === "") {
        $errors[] = "Укажите ФИО.";
    }
    if ($age === "" || (int)$age < 14) {
        $errors[] = "Возраст не указан или меньше 14 лет.";
    }
    if (!in_array($lang, $languages, true)) {
        $errors[] = "Выберите любимый язык программирования.";
    }
    // неотмеченный флажок не попадает в $_POST — проверяем через isset
    $agree = isset($_POST["agree"]);
    $agreeError = !$agree;

    $success = !$errors && $agree;
}

// ---------- Задание 1: таблица умножения (метод GET) ----------
$n = isset($_GET["n"]) ? (int)$_GET["n"] : 0;
$nValid = $n >= 2 && $n <= 9;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Практическая работа №3</title>
  <style>
    body { font-family: sans-serif; max-width: 700px; margin: 30px auto; }
    table { border-collapse: collapse; }
    td, th { padding: 4px 14px; }
    .error { color: red; }
    .card { border: 1px solid #ccc; border-radius: 8px; padding: 10px 16px; background: #f3faf3; }
    form { margin: 10px 0; }
  </style>
</head>
<body>
<h1>Практическая работа №3</h1>

<!-- ===================================================== -->
<h2>Практическая работа №3. Задание 1: Генератор таблицы умножения</h2>

<form method="get">
  <select name="n">
    <?php for ($i = 2; $i <= 9; $i++): ?>
      <option value="<?= $i ?>" <?= $i === $n ? "selected" : "" ?>><?= $i ?></option>
    <?php endfor; ?>
  </select>
  <button type="submit">Показать</button>
</form>

<?php if ($nValid): ?>
  <h3>Таблица умножения на <?= $n ?></h3>
  <table border="1">
    <?php for ($i = 1; $i <= 10; $i++): ?>
      <?php $res = $n * $i; ?>
      <tr <?= $res % 2 == 0 ? 'style="background:#ffe9d2"' : "" ?>>
        <td><?= $n ?> × <?= $i ?></td>
        <td><?= $res ?></td>
      </tr>
    <?php endfor; ?>
  </table>
<?php else: ?>
  <p>Выберите число и нажмите "Показать"</p>
<?php endif; ?>

<!-- ===================================================== -->
<h2>Практическая работа №3. Задание 2: Анкета абитуриента</h2>

<form method="post">
  <p>ФИО:<br>
    <input type="text" name="fio" value="<?= htmlspecialchars($fio) ?>"></p>
  <p>Возраст:<br>
    <input type="number" name="age" value="<?= htmlspecialchars($age) ?>"></p>
  <p>Любимый язык программирования:<br>
    <select name="lang">
      <option value="">— выберите —</option>
      <?php foreach ($languages as $l): ?>
        <option value="<?= $l ?>" <?= $l === $lang ? "selected" : "" ?>><?= $l ?></option>
      <?php endforeach; ?>
    </select></p>
  <p><label><input type="checkbox" name="agree" <?= $sent && !$agreeError ? "checked" : "" ?>>
    Согласен на обработку данных</label></p>
  <button type="submit" name="send" value="1">Отправить</button>
</form>

<?php if ($sent): ?>
  <?php foreach ($errors as $e): ?>
    <p style="color:red"><?= htmlspecialchars($e) ?></p>
  <?php endforeach; ?>

  <?php if ($agreeError): ?>
    <p style="color:red"><b>Без согласия анкета не принимается</b></p>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="card">
      <b>Анкета принята!</b><br>
      Имя: <?= htmlspecialchars($fio) ?><br>
      Возраст: <?= htmlspecialchars($age) ?><br>
      Любимый язык: <?= htmlspecialchars($lang) ?><br>
      <?php if ($lang === "PHP"): ?>
        <i>Отличный выбор!</i>
      <?php endif; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

</body>
</html>
