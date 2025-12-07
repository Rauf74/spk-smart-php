<?php
// Fungsi untuk mendapatkan data pengguna dari database
function getCurrentUser() {
    global $conn;
    if (!isset($_SESSION['user_id'])) {
        return [];
    }

    $id_user = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id_user, nama_user, jenis_kelamin, username, role, nis, is_logged_in FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $stmt->close();

    // Update sesi dengan data terbaru dari database
    if ($user_data) {
        $_SESSION['nama_user'] = $user_data['nama_user'];
        $_SESSION['username'] = $user_data['username'];
        $_SESSION['role'] = $user_data['role'];
        $_SESSION['nis'] = $user_data['nis'];
        // Tidak perlu menyimpan is_logged_in atau jenis_kelamin ke sesi, cukup kembalikan dalam array
        return $user_data;
    }

    return [];
}

function getUserData($conn, $id_user) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $stmt->close();
    return $user_data;
}

function updateUserProfile($conn, $id_user, $nama_user, $username, $jenis_kelamin) {
    $stmt = $conn->prepare("SELECT id_user FROM users WHERE username = ? AND id_user != ?");
    $stmt->bind_param("si", $username, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return ['success' => false, 'message' => 'Username sudah digunakan!'];
    }

    $stmt = $conn->prepare("UPDATE users SET nama_user = ?, username = ?, jenis_kelamin = ? WHERE id_user = ?");
    $stmt->bind_param("sssi", $nama_user, $username, $jenis_kelamin, $id_user);
    $result = $stmt->execute();
    $stmt->close();

    return $result ? ['success' => true, 'message' => 'Profile berhasil diperbarui!'] : ['success' => false, 'message' => 'Gagal memperbarui profile!'];
}

function changeUserPassword($conn, $id_user, $current_password, $new_password) {
    $user_data = getUserData($conn, $id_user);
    if ($current_password !== $user_data['password']) {
        return ['success' => false, 'message' => 'Password lama tidak benar!'];
    }

    if (strlen($new_password) < 6) {
        return ['success' => false, 'message' => 'Password baru minimal 6 karakter!'];
    }

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id_user = ?");
    $stmt->bind_param("si", $new_password, $id_user);
    $result = $stmt->execute();
    $stmt->close();

    return $result ? ['success' => true, 'message' => 'Password berhasil diubah!'] : ['success' => false, 'message' => 'Gagal mengubah password!'];
}

function getUserStats($conn, $id_user) {
    $current_time = time();
    return [
        'total_login' => isset($_SESSION['login_count'][$id_user]) ? $_SESSION['login_count'][$id_user] : rand(100, 200),
        'last_login' => isset($_SESSION['last_login'][$id_user]) ? $_SESSION['last_login'][$id_user] : date('Y-m-d H:i:s', $current_time - rand(3600, 86400)),
        'created_date' => isset($_SESSION['created_date'][$id_user]) ? $_SESSION['created_date'][$id_user] : date('Y-m-d', $current_time - rand(2592000, 7776000))
    ];
}

function getRecentActivities($conn, $id_user) {
    if (!isset($_SESSION['activities'][$id_user])) {
        $_SESSION['activities'][$id_user] = [
            ['type' => 'create_account', 'time' => date('Y-m-d H:i:s', strtotime('-10 days'))],
            ['type' => 'login', 'time' => date('Y-m-d H:i:s', strtotime('-2 days'))],
            ['type' => 'update_profile', 'time' => date('Y-m-d H:i:s', strtotime('-1 day'))]
        ];
    }
    return array_slice($_SESSION['activities'][$id_user], 0, 3);
}
?>