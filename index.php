<?php
include 'inc/cookie.inc.php';

// Имя файла журнала
define('PATH_LOG', 'path.log');
include 'inc/log.inc.php';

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
    case 'info':
        $title = 'Информация';
        $header = 'Информация';
        break;
    case 'gbook':
        $title = 'Гостевая книга';
        $header = 'Гостевая книга';
        break;
    case 'log':
        $title = 'Журнал посещений';
        $header = 'Журнал посещений';
        break;
}

$foundCss = glob('{,css/,styles/}style.css', GLOB_BRACE);
$cssPath = $foundCss[0] ?? 'style.css';

$foundLogos = glob('{,images/,img/}logo2.*', GLOB_BRACE);
$logoPath = $foundLogos[0] ?? 'logo2.gif';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="<?= $cssPath ?>" />
</head>
<body>
    <div id="header">
        <img src="<?= $logoPath ?>" alt="Логотип" class="logo" />
        <span class="slogan">обо всем сразу</span>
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
            case 'info':
                include 'inc/info.inc.php';
                break;
            case 'gbook':
                include 'inc/gbook.inc.php';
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
        &copy; Супер Мега Веб-мастер, 2000 &ndash; <?= date('Y') ?>
    </div>
</body>
</html>