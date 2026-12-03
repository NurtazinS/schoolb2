<?php
$leftMenu = [
    ['link' => 'Домой', 'href' => 'index.php'],
    ['link' => 'О нас', 'href' => 'index.php?id=about'],
    ['link' => 'Контакты', 'href' => 'index.php?id=contact'],
    ['link' => 'Информация', 'href' => 'index.php?id=info'],
    ['link' => 'Гостевая книга', 'href' => 'index.php?id=gbook'],
    ['link' => 'Журнал посещений', 'href' => 'index.php?id=log'],
];

$hour = (int)date('G');
if ($hour >= 0 && $hour < 6) {
    $welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour < 12) {
    $welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
    $welcome = 'Добрый день';
} else {
    $welcome = 'Добрый вечер';
}