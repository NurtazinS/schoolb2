<?php
include 'inc/cookie.inc.php';

// Имя файла журнала
define('PATH_LOG', 'path.log');
include 'inc/log.inc.php';

include 'inc/lib.inc.php';
include 'inc/data.inc.php';

// Инициализация заголовков страницы
$title = 'Сайт нашей школы';
$header = "{$welcome}, Гость!";
$id = strtolower(strip_tags(trim($_GET['id'] ?? '')));

switch ($id) {
    case 'about':
        $title = 'О сайте';
        $header = 'О нашем сайте';
        break;
    case 'contact':
        $title = 'Контакты';
        $header = 'Обратная связь';
        break;
    case 'table':
        $title = 'Таблица умножения';
        $header = 'Таблица умножения';
        break;
    case 'calc':
        $title = 'Онлайн-калькулятор';
        $header = 'Калькулятор';
        break;
    case 'log':
        $title = 'Журнал посещений';
        $header = 'Журнал посещений';
        break;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div id="header">
        <?php include 'inc/top.inc.php'; ?>
    </div>

    <div id="content">
        <h1><?= $header ?></h1>
        <blockquote>
            <?php
            if ($visitCounter === 1) {
                echo 'Спасибо, что зашли на огонек';
            } else {
                echo "Вы зашли к нам {$visitCounter} раз<br>";
                echo "Последнее посещение: {$lastVisit}";
            }
            ?>
        </blockquote>
        <?php
        switch ($id) {
            case 'about':
                include 'inc/about.inc.php';
                break;
            case 'contact':
                include 'inc/contact.inc.php';
                break;
            case 'table':
                include 'inc/table.inc.php';
                break;
            case 'calc':
                include 'inc/calc.inc.php';
                break;
            case 'log':
                include 'inc/view-log.inc.php';
                break;
            default:
                include 'inc/index.inc.php';
        }
        ?>
    </div>

    <div id="nav">
        <?php include 'inc/menu.inc.php'; ?>
    </div>

    <div id="footer">
        <?php include 'inc/bottom.inc.php'; ?>
    </div>
</body>
</html>