<?php
require_once '../config/db.php';
require_once '../functions/penilaian.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

switch ($action) {
    case 'getSiswa':
        echo json_encode(['data' => getSiswaWithPenilaian($conn)]);
        break;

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

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $id_alternatif = $data['id_alternatif'] ?? null;
        $id_user = $data['id_user'] ?? null;
        if ($id_alternatif && $id_user) {
            echo json_encode(['success' => deletePenilaianByAlternatifAndUser($conn, $id_alternatif, $id_user)]);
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
        $penilaianData = $data['penilaian'] ?? null;
        $id_user = $data['id_user'] ?? null;
        if ($penilaianData && $id_user) {
            echo json_encode(['success' => savePenilaian($conn, $penilaianData, $id_user)]);
        } else {
            echo json_encode(['error' => 'Data penilaian atau ID User tidak diberikan']);
        }
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
        break;
}
?>