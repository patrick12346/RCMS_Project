<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$input = getInput();

if ($method === 'POST') {
    validateRequired($input, ['username', 'name', 'password']);
    
    $pdo = getDBConnection();
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$input['username']]);
    if ($stmt->fetch()) {
        jsonError('Username already exists');
    }
    
    if (!empty($input['email'])) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$input['email']]);
        if ($stmt->fetch()) {
            jsonError('Email already registered');
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO users (username, name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'student')");
    $stmt->execute([
        $input['username'],
        $input['name'],
        $input['email'] ?? null,
        $input['phone'] ?? null,
        password_hash($input['password'], PASSWORD_DEFAULT)
    ]);
    
    jsonResponse(['success' => true, 'message' => 'Registration successful! Please login.'], 201);
} else {
    jsonError('Invalid request method', 405);
}