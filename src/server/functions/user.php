<?php
// Fungsi untuk mendapatkan semua user
function getAllUser($conn) {
    $result = $conn->query("SELECT * FROM users");
    if (!$result) {
        return [];
    }
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk menambah user baru
function createUser($conn, $data) {
    $stmt = $conn->prepare("INSERT INTO users (nama_user, jenis_kelamin, username, password, role, nis, is_logged_in) VALUES (?, ?, ?, ?, ?, ?, 0)");
    if (!$stmt) {
        return false;
    }
    $role = $data['role'] ?? 'Siswa';
    $nis = $data['nis'] ?? NULL;
    $jenis_kelamin = $data['jenis_kelamin'] ?? NULL;
    $is_logged_in = 0; // Nilai default untuk is_logged_in
    $stmt->bind_param("sssssi", $data['nama_user'], $jenis_kelamin, $data['username'], $data['password'], $role, $nis);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

// Fungsi untuk memperbarui user
function updateUser($conn, $data) {
    if (!empty($data['password'])) {
        $stmt = $conn->prepare("UPDATE users SET nama_user = ?, jenis_kelamin = ?, username = ?, password = ?, role = ?, nis = ? WHERE id_user = ?");
        if (!$stmt) {
            return false;
        }
        $role = $data['role'] ?? 'Siswa';
        $nis = $data['nis'] ?? NULL;
        $jenis_kelamin = $data['jenis_kelamin'] ?? NULL;
        $stmt->bind_param("ssssssi", $data['nama_user'], $jenis_kelamin, $data['username'], $data['password'], $role, $nis, $data['id_user']);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama_user = ?, jenis_kelamin = ?, username = ?, role = ?, nis = ? WHERE id_user = ?");
        if (!$stmt) {
            return false;
        }
        $role = $data['role'] ?? 'Siswa';
        $nis = $data['nis'] ?? NULL;
        $jenis_kelamin = $data['jenis_kelamin'] ?? NULL;
        $stmt->bind_param("sssssi", $data['nama_user'], $jenis_kelamin, $data['username'], $role, $nis, $data['id_user']);
    }
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

// Fungsi untuk menghapus user
function deleteUser($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id_user = ?");
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

// Fungsi untuk mengecek apakah username sudah ada
function isUsernameExists($conn, $username, $excludeId = null) {
    if ($excludeId) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id_user != ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("si", $username, $excludeId);
    } else {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $username);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_row()[0];
    $stmt->close();
    
    return $count > 0;
}
?>