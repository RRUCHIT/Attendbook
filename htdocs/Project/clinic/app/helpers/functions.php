<?php
function base_url($path = '') {
    $base = '/Project/clinic';
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}

function redirect($path = '') {
    $url = base_url($path);
    header('Location: ' . $url);
    exit;
}

function view($view, $data = []) {
    extract($data);
    require __DIR__ . '/../views/' . $view . '.php';
}

function csrf_token() {
    if(empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        error_log('Session CSRF Token: ' . ($_SESSION['csrf_token'] ?? 'NOT SET'));
        error_log('POST CSRF Token: ' . ($_POST['csrf_token'] ?? 'NOT SET'));
        if(empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
            error_log('CSRF Token Mismatch or Missing');
            die('Invalid CSRF token');
        }
    }
}

function auth_user() {
    return $_SESSION['user'] ?? null;
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function require_login() {
    if(!is_logged_in()) {
        redirect('auth/login');
    }
}

function require_role($roles = []) {
    require_login();
    $user = auth_user();
    if(!$user || !in_array($user['role'], (array)$roles)) {
        redirect('');
    }
}
