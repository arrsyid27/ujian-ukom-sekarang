<?php
require_once __DIR__ . '/db.php';

function current_user() {
    if (!empty($_SESSION['user_id'])) {
        $pdo = db_connect();
        $stmt = $pdo->prepare('SELECT id, username, full_name, email, created_at FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('index.php');
    }
}

function page_title($title = '') {
    return trim($title . ' | ' . APP_NAME);
}

function count_rows($table) {
    $pdo = db_connect();
    $stmt = $pdo->query('SELECT COUNT(*) FROM ' . $table);
    return (int)$stmt->fetchColumn();
}

function count_stock() {
    $pdo = db_connect();
    $stmt = $pdo->query('SELECT SUM(stock) FROM products');
    return (int)$stmt->fetchColumn();
}

function get_nav_active($page) {
    return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
}
