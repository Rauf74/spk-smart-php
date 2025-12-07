<?php
require_once '../config/db.php';
require_once '../functions/subkriteria.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'list':
        $id_kriteria = $_GET['id_kriteria'] ?? null;
        if ($id_kriteria) {
            echo json_encode(['data' => getSubkriteriaByKriteria($conn, $id_kriteria)]);
        } else {
            echo json_encode(['data' => getAllSubkriteria($conn)]);
        }
        break;

    case 'by_kriteria':
        $id_kriteria = $_GET['id_kriteria'] ?? null;
        if ($id_kriteria) {
            echo json_encode(['data' => getSubkriteriaByKriteria($conn, $id_kriteria)]);
        } else {
            echo json_encode(['error' => 'ID kriteria tidak diberikan']);
        }
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = createSubkriteria($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Gagal menambahkan subkriteria. Nilai sudah ada untuk kriteria ini.']);
        }
        break;

    case 'edit':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = updateSubkriteria($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Gagal mengedit subkriteria. Nilai sudah ada untuk kriteria ini.']);
        }
        break;

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if ($id) {
            echo json_encode(['success' => deleteSubkriteria($conn, $id)]);
        } else {
            echo json_encode(['error' => 'ID tidak diberikan']);
        }
        break;

    case 'single':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $sub = getSubkriteriaById($conn, $id);
            if ($sub) {
                echo json_encode(['success' => true, 'data' => $sub]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Data tidak ditemukan']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'ID tidak diberikan']);
        }
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>