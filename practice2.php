<meta charset="UTF-8">
<?php
// ПРАКТИЧЕСКАЯ РАБОТА №2
// Тема: встроенные функции PHP (строки, массивы, числа, даты) и собственные функции

echo "<h1>Практическая работа №2</h1>";

// =====================================================
// Задание 1: «Генератор паролей»
// =====================================================
echo "<h2>Практическая работа №2. Задание 1: Генератор паролей</h2>";

$login = "petrov";

// первые 3 буквы логина в верхнем регистре
$part1 = mb_strtoupper(mb_substr($login, 0, 3));
// случайное число от 100 до 999
$part2 = rand(100, 999);
// случайный спецсимвол из массива
$symbols = ["!", "#", "$", "%"];
$part3 = $symbols[rand(0, count($symbols) - 1)];

$password = $part1 . $part2 . $part3;

echo "Пароль: $password<br>";
echo "Длина пароля: " . mb_strlen($password) . "<br>";

// если короче 8 символов — дополняем справа "!" до длины 8
if (mb_strlen($password) < 8) {
    $password = str_pad($password, 8, "!", STR_PAD_RIGHT);
    echo "Пароль короче 8 символов, дополнен: $password (длина " . mb_strlen($password) . ")<br>";
}

// маскировка: первые 2 символа видны, остальные заменены на *
$masked = mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2);
echo "Итоговый пароль в замаскированном виде: $masked<br>";


// =====================================================
// Задание 2: «Анализ списка покупок»
// =====================================================
echo "<h2>Практическая работа №2. Задание 2: Анализ списка покупок</h2>";

// Собственная функция: форматирование цены
function formatPrice($p) {
    return $p . " руб.";
}

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$names  = [];
$prices = [];

$items = explode(",", $data);          // разделили на позиции
foreach ($items as $item) {
    $parts = explode(":", trim($item)); // товар и цена; trim убирает пробелы после запятых
    $names[]  = trim($parts[0]);
    $prices[] = (int)trim($parts[1]);
}

echo "<b>Список товаров:</b><br>";
foreach ($names as $i => $name) {
    echo "$name — " . formatPrice($prices[$i]) . "<br>";
}

$total = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$maxName = $names[array_search($maxPrice, $prices)];
$minName = $names[array_search($minPrice, $prices)];
$avg = round($total / count($prices));

echo "<br>Общая сумма: " . formatPrice($total) . "<br>";
echo "Самый дорогой товар: $maxName (" . formatPrice($maxPrice) . ")<br>";
echo "Самый дешёвый товар: $minName (" . formatPrice($minPrice) . ")<br>";
echo "Средняя цена: " . formatPrice($avg) . "<br>";

sort($names);   // sort() изменяет сам массив
echo "Товары по алфавиту: " . implode(", ", $names) . "<br>";
