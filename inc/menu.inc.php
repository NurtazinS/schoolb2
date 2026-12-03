<h2>Навигация по сайту</h2>
<?php
if (function_exists('drawMenu')) {
    drawMenu($leftMenu);
} else {
    echo '<ul>';
    foreach ($leftMenu as $item) {
        echo "<li><a href='{$item['href']}'>{$item['link']}</a></li>";
    }
    echo '</ul>';
}
?>