<?php
require_once '../config/db.php';
require_once '../functions/alternatif.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'list':
        echo json_encode(['data' => getAllAlternatif($conn)]);
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = createAlternatif($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            $error = isKodeOrNamaAlternatifExists($conn, $data['kode_alternatif'], $data['nama_alternatif']) ?
                'Gagal menambahkan alternatif. Kode Alternatif atau Nama Alternatif sudah digunakan.' :
                'Gagal menambahkan alternatif.';
            echo json_encode(['success' => false, 'error' => $error]);
        }
        break;

    case 'edit':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = updateAlternatif($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            $error = isKodeOrNamaAlternatifExists($conn, $data['kode_alternatif'], $data['nama_alternatif'], $data['id_alternatif']) ?
                'Gagal mengedit alternatif. Kode Alternatif atau Nama Alternatif sudah digunakan.' :
                'Gagal mengedit alternatif.';
            echo json_encode(['success' => false, 'error' => $error]);
        }
        break;

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if ($id) {
            echo json_encode(['success' => deleteAlternatif($conn, $id)]);
        } else {
            echo json_encode(['error' => 'ID tidak diberikan']);
        }
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>