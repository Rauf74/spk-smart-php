<?php
require_once '../config/db.php';
require_once '../functions/perhitungan_siswa.php';

$action = $_GET['action'] ?? '';
$id_user = $_GET['id_user'] ?? null;
header('Content-Type: application/json');

try {
    switch ($action) {
        case 'list-kriteria':
            echo json_encode(['data' => getKriteriaForPerhitungan($conn)]);
            break;

        case 'list-combined-kriteria':
            echo json_encode(['data' => getCombinedKriteriaData($conn)]);
            break;

        case 'list-nilai-kriteria':
            echo json_encode(['data' => getNilaiKriteriaAlternatif($conn, $id_user)]);
            break;

        case 'list-nilai-utility':
            echo json_encode(['data' => getNilaiUtilityAlternatif($conn, $id_user)]);
            break;

        case 'list-raw-utility':
            echo json_encode(['data' => getRawUtilityData($conn, $id_user)]);
            break;

        case 'list-nilai-akhir':
            echo json_encode(['data' => getNilaiAkhirAlternatif($conn, $id_user)]);
            break;

        case 'list-kriteria-header':
            echo json_encode(['data' => getKriteriaList($conn)]);
            break;

        case 'detail-kriteria':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $kriteria = getKriteriaById($conn, $id);
                if ($kriteria) {
                    echo json_encode(['data' => $kriteria]);
                } else {
                    echo json_encode(['error' => 'Kriteria tidak ditemukan']);
                }
            } else {
                echo json_encode(['error' => 'ID kriteria tidak diberikan']);
            }
            break;

        case 'total-kriteria':
            echo json_encode(['total' => getTotalKriteria($conn)]);
            break;

        case 'total-alternatif':
            echo json_encode(['total' => getTotalAlternatif($conn)]);
            break;

        case 'total-bobot':
            echo json_encode(['total_bobot' => getTotalBobotKriteria($conn)]);
            break;

        case 'total-normalisasi':
            echo json_encode(['total_normalisasi' => getTotalNormalisasiBobot($conn)]);
            break;

        default:
            echo json_encode(['error' => 'Action tidak valid']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>