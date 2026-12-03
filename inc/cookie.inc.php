<?php
$visitCounter = 0;
if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int)$_COOKIE['visitCounter'];
}
$visitCounter++;

$lastVisit = '';
if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = date('d-m-Y H:i:s', (int)$_COOKIE['lastVisit']);
}

if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', (int)$_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('visitCounter', (string)$visitCounter, time() + 86400 * 30);
    setcookie('lastVisit', (string)time(), time() + 86400 * 30);
}