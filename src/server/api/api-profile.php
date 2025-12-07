<?php
require_once '../../components/auth-session.php';
require_once '../config/db.php';
require_once '../functions/profile.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'Sesi tidak valid. Silakan login kembali.';
    echo json_encode($response);
    exit();
}

$id_user = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'update_profile':
            $nama_user = trim($_POST['nama_user']);
            $username = trim($_POST['username']);
            $jenis_kelamin = trim($_POST['jenis_kelamin']);
            if (empty($nama_user) || empty($username)) {
                $response['message'] = 'Nama dan username tidak boleh kosong!';
            } else {
                $result = updateUserProfile($conn, $id_user, $nama_user, $username, $jenis_kelamin);
                if ($result['success']) {
                    $_SESSION['nama_user'] = $nama_user;
                    $_SESSION['username'] = $username;
                    $_SESSION['jenis_kelamin'] = $jenis_kelamin;
                }
                $response = $result;
            }
            break;

        case 'change_password':
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $response['message'] = 'Semua field password harus diisi!';
            } elseif ($new_password !== $confirm_password) {
                $response['message'] = 'Konfirmasi password tidak cocok!';
            } else {
                $response = changeUserPassword($conn, $id_user, $current_password, $new_password);
            }
            break;

        default:
            $response['message'] = 'Aksi tidak valid!';
            break;
    }
}

echo json_encode($response);
?>