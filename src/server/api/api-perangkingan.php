<?php
require_once '../config/db.php';
require_once '../functions/perangkingan.php';

$action = $_GET['action'] ?? '';
$id_user = $_GET['id_user'] ?? null;
header('Content-Type: application/json');

try {
    switch ($action) {
        case 'list-siswa':
            echo json_encode(['data' => getDaftarSiswa($conn)]);
            break;

        case 'list-perangkingan':
            if ($id_user) {
                echo json_encode(['data' => getDataPerangkingan($conn, $id_user)]);
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        case 'list-ranking':
            if ($id_user) {
                echo json_encode(['data' => getRankingAlternatif($conn, $id_user)]);
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        case 'alternatif-terbaik':
            if ($id_user) {
                $terbaik = getAlternatifTerbaik($conn, $id_user);
                if ($terbaik) {
                    echo json_encode(['data' => $terbaik]);
                } else {
                    echo json_encode(['error' => 'Tidak ada data alternatif']);
                }
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        case 'alternatif-by-rank':
            $rank = $_GET['rank'] ?? null;
            if ($id_user && $rank) {
                $alternatif = getAlternatifByRank($conn, $id_user, $rank);
                if ($alternatif) {
                    echo json_encode(['data' => $alternatif]);
                } else {
                    echo json_encode(['error' => 'Alternatif dengan ranking tersebut tidak ditemukan']);
                }
            } else {
                echo json_encode(['error' => 'ID pengguna atau ranking tidak diberikan']);
            }
            break;

        case 'total-alternatif-ranking':
            if ($id_user) {
                echo json_encode(['total' => getTotalAlternatifRanking($conn, $id_user)]);
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        case 'has-data':
            if ($id_user) {
                echo json_encode(['has_data' => hasDataPerangkingan($conn, $id_user)]);
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        case 'statistik':
            if ($id_user) {
                echo json_encode(['data' => getStatistikPerangkingan($conn, $id_user)]);
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        case 'datatables':
            if ($id_user) {
                echo json_encode(getDataPerangkinganForDataTables($conn, $id_user));
            } else {
                echo json_encode(['error' => 'ID pengguna tidak diberikan']);
            }
            break;

        default:
            echo json_encode(['error' => 'Action tidak valid']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>