<?php
// Mulai output buffering untuk mencegah output yang tidak diinginkan
ob_start();

// Pastikan sesi dimulai
session_start();

require_once '../config/db.php';
require_once '../functions/user.php';

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');
// Tambahkan header untuk mencegah caching
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Bersihkan buffer sebelum mengirim JSON
function sendJsonResponse($data) {
    ob_clean(); // Bersihkan output buffer
    echo json_encode($data);
    ob_end_flush(); // Hentikan buffering
    exit();
}

switch ($action) {
    case 'list':
        sendJsonResponse(['data' => getAllUser($conn)]);
        break;

    // Untuk Dropdown Siswa di Data Perhitungan
    case 'list-siswa':
        $result = $conn->query("SELECT id_user, nama_user, nis FROM users WHERE role = 'Siswa' ORDER BY nama_user");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        sendJsonResponse(['data' => $rows]);
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);

        // Validasi input
        if (!$data || !isset($data['nama_user']) || !isset($data['username']) || !isset($data['password']) || !isset($data['role'])) {
            sendJsonResponse(['success' => false, 'error' => 'Data wajib diisi']);
        }

        // Validasi username sudah ada atau belum
        if (isUsernameExists($conn, $data['username'])) {
            sendJsonResponse(['success' => false, 'error' => 'Username sudah digunakan']);
        } else {
            $result = createUser($conn, $data);
            sendJsonResponse(['success' => $result]);
        }
        break;

    case 'edit':
        $data = json_decode(file_get_contents('php://input'), true);

        // Validasi input
        if (!$data || !isset($data['id_user']) || !isset($data['nama_user']) || !isset($data['username']) || !isset($data['role'])) {
            sendJsonResponse(['success' => false, 'error' => 'Data wajib diisi']);
        }

        // Validasi username sudah ada atau belum (kecuali untuk user yang sedang diedit)
        if (isUsernameExists($conn, $data['username'], $data['id_user'])) {
            sendJsonResponse(['success' => false, 'error' => 'Username sudah digunakan']);
        } else {
            $result = updateUser($conn, $data);
            sendJsonResponse(['success' => $result]);
        }
        break;

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if ($id) {
            // Cek apakah user yang akan dihapus adalah user yang sedang login
            if ($id == ($_SESSION['user_id'] ?? 0)) {
                sendJsonResponse(['success' => false, 'error' => 'Tidak dapat menghapus user yang sedang login']);
            } else {
                $result = deleteUser($conn, $id);
                sendJsonResponse(['success' => $result]);
            }
        } else {
            sendJsonResponse(['error' => 'ID tidak diberikan']);
        }
        break;

    default:
        sendJsonResponse(['error' => 'Action tidak valid']);
        break;
}

// Pastikan tidak ada output setelah ini
ob_end_flush();
?>