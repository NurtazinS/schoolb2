<?php
$logFile = 'log/' . PATH_LOG;

if (is_file($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo '<ul>';
    foreach ($lines as $line) {
        $parts = explode('|', $line);
        if (count($parts) === 3) {
            [$dt, $page, $ref] = $parts;
            $formattedDate = date('d-m-Y H:i:s', (int)$dt);
            $safePage = htmlspecialchars($page, ENT_QUOTES, 'UTF-8');
            $safeRef = htmlspecialchars($ref, ENT_QUOTES, 'UTF-8');
            echo "<li>{$formattedDate} - {$safePage} -&gt; {$safeRef}</li>";
        }
    }
    echo '</ul>';
} else {
    echo '<p>Журнал посещений пуст.</p>';
}