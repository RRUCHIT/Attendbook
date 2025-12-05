<?php
// models/User.php
require_once __DIR__ . '/../config/db.php';

class User {
    public static function create($name, $email, $password) {
        global $pdo;
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (:name, :email, :hash, NOW())');
        $stmt->execute([':name'=>$name, ':email'=>$email, ':hash'=>$hash]);
        return $pdo->lastInsertId();
    }

    public static function findByEmail($email) {
        global $pdo;
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email'=>$email]);
        return $stmt->fetch();
    }

    public static function findById($id) {
        global $pdo;
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
}
