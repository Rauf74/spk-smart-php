<?php
require_once '../config/db.php';
require_once '../functions/register.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'register':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data['nama_user'] || !$data['username'] || !$data['password'] || !$data['nis'] || !$data['jenis_kelamin']) {
            echo json_encode(['error' => 'Semua field wajib diisi']);
        } elseif (checkUsernameDuplicate($conn, $data['username'])) {
            echo json_encode(['error' => 'Username sudah digunakan']);
        } elseif (checkNisDuplicate($conn, $data['nis'])) {
            echo json_encode(['error' => 'NIS sudah terdaftar']);
        } else {
            echo json_encode(['success' => registerSiswa($conn, $data)]);
        }
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>