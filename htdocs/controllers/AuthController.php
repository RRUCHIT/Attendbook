<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';

function handleRegister() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $errors = [];
    if (!$name) $errors[] = 'Name required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (strlen($password) < 6) $errors[] = 'Password must be >= 6 chars';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
    if (User::findByEmail($email)) $errors[] = 'Email already registered';
    if ($errors) {
        $_SESSION['register_errors'] = $errors;
        return;
    }
    $id = User::create($name, $email, $password);
    $_SESSION['user_id'] = $id;
    $_SESSION['welcome_message'] = 'Registration successful! Welcome aboard.';
    header('Location: dashboard.php');
    exit;
}

function handleLogin() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = User::findByEmail($email);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        $_SESSION['login_error'] = 'Invalid email or password';
        return;
    }
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['welcome_message'] = 'Welcome back!';
    header('Location: dashboard.php');
    exit;
}

