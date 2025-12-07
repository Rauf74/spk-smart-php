<?php
require_once '../config/db.php';
require_once '../functions/penilaian_siswa.php';
$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'listByUser':
        $id_user = $_GET['id_user'] ?? null;
        if ($id_user) {
            echo json_encode(['data' => getAllPenilaianByUser($conn, $id_user)]);
        } else {
            echo json_encode(['error' => 'ID User tidak diberikan']);
        }
        break;
        
    case 'getByAlternatifAndUser':
        $id_alternatif = $_GET['id_alternatif'] ?? null;
        $id_user = $_GET['id_user'] ?? null;
        if ($id_alternatif && $id_user) {
            echo json_encode(['data' => getPenilaianByAlternatifAndUser($conn, $id_alternatif, $id_user)]);
        } else {
            echo json_encode(['error' => 'ID Alternatif atau ID User tidak diberikan']);
        }
        break;
        
    case 'getPertanyaanByAlternatif':
        $id_alternatif = $_GET['id_alternatif'] ?? null;
        if ($id_alternatif) {
            echo json_encode(['data' => getPertanyaanByAlternatif($conn, $id_alternatif)]);
        } else {
            echo json_encode(['error' => 'ID Alternatif tidak diberikan']);
        }
        break;
        
    case 'getSubkriteriaByKriteria':
        $id_kriteria = $_GET['id_kriteria'] ?? null;
        if ($id_kriteria) {
            echo json_encode(['data' => getSubkriteriaByKriteria($conn, $id_kriteria)]);
        } else {
            echo json_encode(['error' => 'ID Kriteria tidak diberikan']);
        }
        break;
        
    case 'save':
        $data = json_decode(file_get_contents('php://input'), true);
        $id_user = $data['id_user'] ?? null;
        if (isset($data['penilaian']) && is_array($data['penilaian']) && $id_user) {
            echo json_encode(['success' => savePenilaian($conn, $data['penilaian'], $id_user)]);
        } else {
            echo json_encode(['error' => 'Data penilaian atau ID User tidak valid']);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>