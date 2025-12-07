<?php
require_once '../config/db.php';
require_once '../functions/login.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = loginUser($conn, $data);
        echo json_encode($result);
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>