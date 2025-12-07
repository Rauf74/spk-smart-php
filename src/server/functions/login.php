<?php
// Fungsi untuk login pengguna
function loginUser($conn, $data) {
    $stmt = $conn->prepare("SELECT id_user, nama_user, username, password, role, nis, jenis_kelamin FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $data['username'], $data['password']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Set session data
        session_start();

        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_user'] = $user['nama_user'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nis'] = $user['nis'];
        $_SESSION['jenis_kelamin'] = $user['jenis_kelamin'];

        // Update is_logged_in status to 1
        $stmt = $conn->prepare("UPDATE users SET is_logged_in = 1 WHERE id_user = ?");
        $stmt->bind_param("i", $user['id_user']);
        $stmt->execute();
        $stmt->close();

        return ['success' => true, 'user' => $user];
    }
    return ['success' => false, 'error' => 'Username atau password salah'];
}
?>