<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$input = getInput();

requireLogin();
$currentUser = getCurrentUser();
$pdo = getDBConnection();

if ($method === 'PUT') {
    $action = $_GET['action'] ?? null;
    
    if ($action === 'password') {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$currentUser['id']]);
        $user = $stmt->fetch();
        
        if (!password_verify($input['current_password'], $user['password'])) {
            jsonError('当前密码错误');
        }
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([password_hash($input['new_password'], PASSWORD_DEFAULT), $currentUser['id']]);
        
        jsonResponse(['success' => true]);
    }
    
    $id = $_GET['id'] ?? null;
    
    if (!$id || $id != $currentUser['id']) {
        jsonError('Invalid user ID');
    }
    
    requirePermission('users.manage');
    
    $fields = [];
    $params = [];
    
    if (isset($input['name'])) {
        $fields[] = "name = ?";
        $params[] = $input['name'];
    }
    if (isset($input['email'])) {
        $fields[] = "email = ?";
        $params[] = $input['email'];
    }
    if (isset($input['phone'])) {
        $fields[] = "phone = ?";
        $params[] = $input['phone'];
    }
    
    if (empty($fields)) {
        jsonError('No fields to update');
    }
    
    $params[] = $id;
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    jsonResponse(['success' => true]);
    
} elseif ($method === 'DELETE') {
    requirePermission('users.manage');
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        jsonError('User ID required');
    }
    
    if ($id == $currentUser['id']) {
        jsonError('Cannot delete yourself');
    }
    
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    
    jsonResponse(['success' => true]);
    
} elseif ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    
    if ($id) {
        $stmt = $pdo->prepare("SELECT id, username, name, role, email, phone, created_at, last_login FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if ($user) {
            jsonResponse(['user' => $user]);
        } else {
            jsonError('User not found', 404);
        }
    } else {
        jsonError('User ID required');
    }
} else {
    jsonError('Method not allowed', 405);
}
