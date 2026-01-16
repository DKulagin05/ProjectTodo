<?php
header('Content-Type: application/json; charset=utf-8');
$pdo = new PDO("mysql:host=localhost;dbname=todo;charset=utf8mb4", "root", "0000");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

if ($method === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO tasks (task) VALUES (?)");
    $stmt->execute([$input['task']]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $data);
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id=?");
    $stmt->execute([$data['id']]);
    echo json_encode(['success' => true]);
    exit;
}

if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $data);
    $stmt = $pdo->prepare("UPDATE tasks SET is_completed=? WHERE id=?");
    $stmt->execute([$data['completed'], $data['id']]);
    echo json_encode(['success' => true]);
    exit;
}