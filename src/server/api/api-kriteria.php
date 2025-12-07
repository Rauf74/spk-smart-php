<?php
require_once '../config/db.php';
require_once '../functions/kriteria.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'list':
        echo json_encode(['data' => getAllKriteria($conn)]);
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = createKriteria($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            $error = '';
            if (isKodeOrNamaKriteriaExists($conn, $data['kode_kriteria'], $data['nama_kriteria'])) {
                $error = 'Gagal menambahkan kriteria. Kode Kriteria atau Nama Kriteria sudah digunakan.';
            } else {
                $error = 'Gagal menambahkan kriteria. Total bobot melebihi 100%.';
            }
            echo json_encode(['success' => false, 'error' => $error]);
        }
        break;

    case 'edit':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = updateKriteria($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            $error = '';
            if (isKodeOrNamaKriteriaExists($conn, $data['kode_kriteria'], $data['nama_kriteria'], $data['id_kriteria'])) {
                $error = 'Gagal mengedit kriteria. Kode Kriteria atau Nama Kriteria sudah digunakan.';
            } else {
                $error = 'Gagal mengedit kriteria. Total bobot melebihi 100%.';
            }
            echo json_encode(['success' => false, 'error' => $error]);
        }
        break;

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if ($id) {
            echo json_encode(['success' => deleteKriteria($conn, $id)]);
        } else {
            echo json_encode(['error' => 'ID tidak diberikan']);
        }
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>