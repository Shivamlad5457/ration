<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function require_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../pages/login.php');
        exit;
    }
}
function flash($key, $msg = null) {
    if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return; }
    if (!empty($_SESSION['flash'][$key])) {
        $m = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    return null;
}
