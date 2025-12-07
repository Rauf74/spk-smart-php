<?php
session_start(); // Pastikan sesi dimulai
require_once '../config/db.php';
require_once '../functions/perangkingan_siswa.php';

$action = $_GET['action'] ?? '';
// Ambil id_user dari sesi atau parameter GET (untuk fleksibilitas)
$id_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ($_GET['id_user'] ?? null);
header('Content-Type: application/json');

try {
    if (!$id_user) {
        throw new Exception('ID pengguna tidak ditemukan. Silakan login kembali.');
    }

    switch ($action) {
        case 'list-perangkingan':
            echo json_encode(['data' => getDataPerangkingan($conn, $id_user)]);
            break;

        case 'list-ranking':
            echo json_encode(['data' => getRankingAlternatif($conn, $id_user)]);
            break;

        case 'alternatif-terbaik':
            $terbaik = getAlternatifTerbaik($conn, $id_user);
            if ($terbaik) {
                echo json_encode(['data' => $terbaik]);
            } else {
                echo json_encode(['error' => 'Tidak ada data alternatif']);
            }
            break;

        case 'alternatif-by-rank':
            $rank = $_GET['rank'] ?? null;
            if ($rank) {
                $alternatif = getAlternatifByRank($conn, $id_user, $rank);
                if ($alternatif) {
                    echo json_encode(['data' => $alternatif]);
                } else {
                    echo json_encode(['error' => 'Alternatif dengan ranking tersebut tidak ditemukan']);
                }
            } else {
                echo json_encode(['error' => 'Ranking tidak diberikan']);
            }
            break;
            
        case 'get-user-info':
            $userInfo = getUserInfo($conn, $id_user);
            if ($userInfo) {
                echo json_encode(['success' => true, 'data' => $userInfo]);
            } else {
                echo json_encode(['success' => false, 'error' => 'User tidak ditemukan']);
            }
            break;

        case 'total-alternatif-ranking':
            echo json_encode(['total' => getTotalAlternatifRanking($conn, $id_user)]);
            break;

        case 'has-data':
            echo json_encode(['has_data' => hasDataPerangkingan($conn, $id_user)]);
            break;

        case 'statistik':
            echo json_encode(['data' => getStatistikPerangkingan($conn, $id_user)]);
            break;

        case 'datatables':
            echo json_encode(getDataPerangkinganForDataTables($conn, $id_user));
            break;

        default:
            echo json_encode(['error' => 'Action tidak valid']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>