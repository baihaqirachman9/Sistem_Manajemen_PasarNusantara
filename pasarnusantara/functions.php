<?php
function redirect($path = '') {
    $target = BASE_URL . '/' . ltrim($path, '/');
    header('Location: ' . $target);
    exit;
}

function e($str) {
    return htmlspecialchars($string ?? '');
}

function flash_set($key, $message) {
    if (!session_id()) session_start();
    $_SESSION['flash'][$key] = $message;
}

function flash_get($key) {
    if (!session_id()) session_start();
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}
