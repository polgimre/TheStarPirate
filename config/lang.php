<?php
session_start();

$availableLangs = ['en', 'hu', 'de'];
$defaultLang = 'en';

if (isset($_GET['lang']) && in_array($_GET['lang'], $availableLangs)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$langCode = $_SESSION['lang'] ?? $defaultLang;

$langFile = __DIR__ . '/../lang/' . $langCode . '.php';

if (!file_exists($langFile)) {
    $langFile = __DIR__ . '/../lang/' . $defaultLang . '.php';
}

$lang = require $langFile;

function __($key) {
    global $lang;
    return $lang[$key] ?? $key;
}