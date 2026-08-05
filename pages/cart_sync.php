<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

switch ($action) {
    case 'sync':
        $_SESSION['cart'] = $data['cart'] ?? [];
        echo json_encode(['success' => true, 'count' => count($_SESSION['cart'])]);
        break;

    case 'get':
        echo json_encode(['cart' => $_SESSION['cart'] ?? []]);
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Unknown action']);
}
