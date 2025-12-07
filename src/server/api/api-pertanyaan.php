<?php
require_once '../config/db.php';
require_once '../functions/pertanyaan.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'list':
        $id_alternatif = $_GET['id_alternatif'] ?? null;
        if ($id_alternatif) {
            echo json_encode(['data' => getPertanyaanByAlternatif($conn, $id_alternatif)]);
        } else {
            echo json_encode(['data' => getAllPertanyaan($conn)]);
        }
        break;

    case 'by_alternatif':
        $id_alternatif = $_GET['id_alternatif'] ?? null;
        if ($id_alternatif) {
            echo json_encode(['data' => getPertanyaanByAlternatif($conn, $id_alternatif)]);
        } else {
            echo json_encode(['error' => 'ID alternatif tidak diberikan']);
        }
        break;

    case 'single':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $pertanyaan = getPertanyaanById($conn, $id);
            if ($pertanyaan) {
                echo json_encode(['success' => true, 'data' => $pertanyaan]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Data tidak ditemukan']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'ID tidak diberikan']);
        }
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = createPertanyaan($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Gagal menambahkan pertanyaan. Teks pertanyaan sudah ada untuk kriteria dan alternatif ini.']);
        }
        break;

    case 'edit':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = updatePertanyaan($conn, $data);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Gagal mengedit pertanyaan. Teks pertanyaan sudah ada untuk kriteria dan alternatif ini.']);
        }
        break;

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if ($id) {
            echo json_encode(['success' => deletePertanyaan($conn, $id)]);
        } else {
            echo json_encode(['error' => 'ID tidak diberikan']);
        }
        break;

    case 'kriteria-options':
        echo json_encode(['data' => getKriteriaOptions($conn)]);
        break;

    case 'alternatif-options':
        echo json_encode(['data' => getAlternatifOptions($conn)]);
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>