<?php
// config/lang.php

// Démarrer la session pour la persistance de la langue
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Déterminer la langue (priorité : URL > session > cookie > défaut)
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];
    // Sauvegarder dans la session ET dans un cookie de 30 jours
    $_SESSION['site_lang'] = $lang;
    setcookie('site_lang', $lang, time() + (86400 * 30), "/");
} elseif (isset($_SESSION['site_lang'])) {
    $lang = $_SESSION['site_lang'];
} elseif (isset($_COOKIE['site_lang'])) {
    $lang = $_COOKIE['site_lang'];
    $_SESSION['site_lang'] = $lang; // Synchroniser la session avec le cookie
} else {
    $lang = 'en';
}

// Langues autorisées
$allowed_langs = ['en', 'fr', 'ar'];
if (!in_array($lang, $allowed_langs)) {
    $lang = 'en';
}

// Charger le dictionnaire de la langue
$lang_file = __DIR__ . '/../lang/' . $lang . '.php';
if (file_exists($lang_file)) {
    require_once $lang_file;
} else {
    // Repli vers l'anglais si problème
    require_once __DIR__ . '/../lang/en.php';
}

// Fonction helper de traduction
function __($key) {
    global $translations;
    return isset($translations[$key]) ? htmlspecialchars($translations[$key]) : htmlspecialchars($key);
}
?>
