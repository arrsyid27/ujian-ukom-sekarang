<?php
// NOT4POSERS POS konfigurasi
// Sesuaikan dengan environment server MySQL Anda
define('DB_HOST', 'localhost');
define('DB_NAME', 'n4p_pos');
define('DB_USER', 'root');
define('DB_PASS', 'sistem');
define('APP_NAME', 'Not4Posers');
define('APP_SHORT', 'N4P');

session_start();

function flash($key, $message = null) {
    if ($message === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $message;
}
