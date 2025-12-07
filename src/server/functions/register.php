<?php
// Fungsi untuk mendaftarkan siswa baru
function registerSiswa($conn, $data) {
    $stmt = $conn->prepare("INSERT INTO users (nama_user, username, password, role, nis, jenis_kelamin) VALUES (?, ?, ?, 'Siswa', ?, ?)");
    $stmt->bind_param("sssss", $data['nama_user'], $data['username'], $data['password'], $data['nis'], $data['jenis_kelamin']);
    return $stmt->execute();
}

// Fungsi untuk memeriksa duplikat username
function checkUsernameDuplicate($conn, $username) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_row()[0] > 0;
}

// Fungsi untuk memeriksa duplikat NIS
function checkNisDuplicate($conn, $nis) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE nis = ?");
    $stmt->bind_param("s", $nis);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_row()[0] > 0;
}
?>