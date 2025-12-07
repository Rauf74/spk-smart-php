<?php
// Fungsi untuk mendapatkan semua alternatif
function getAllAlternatif($conn) {
    $result = $conn->query("SELECT * FROM alternatif");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk memeriksa apakah kode_alternatif atau nama_alternatif sudah digunakan
function isKodeOrNamaAlternatifExists($conn, $kode_alternatif, $nama_alternatif, $id_alternatif = null) {
    $query = "SELECT COUNT(*) as count FROM alternatif WHERE (kode_alternatif = ? OR nama_alternatif = ?)";
    $params = [$kode_alternatif, $nama_alternatif];
    $types = "ss";

    if ($id_alternatif !== null) {
        $query .= " AND id_alternatif != ?";
        $params[] = $id_alternatif;
        $types .= "i";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}

// Fungsi untuk menambah alternatif baru
function createAlternatif($conn, $data) {
    if (isKodeOrNamaAlternatifExists($conn, $data['kode_alternatif'], $data['nama_alternatif'])) {
        return false;
    }
    $stmt = $conn->prepare("INSERT INTO alternatif (kode_alternatif, nama_alternatif) VALUES (?, ?)");
    $stmt->bind_param("ss", $data['kode_alternatif'], $data['nama_alternatif']);
    return $stmt->execute();
}

// Fungsi untuk memperbarui alternatif
function updateAlternatif($conn, $data) {
    if (isKodeOrNamaAlternatifExists($conn, $data['kode_alternatif'], $data['nama_alternatif'], $data['id_alternatif'])) {
        return false;
    }
    $stmt = $conn->prepare("UPDATE alternatif SET kode_alternatif = ?, nama_alternatif = ? WHERE id_alternatif = ?");
    $stmt->bind_param("ssi", $data['kode_alternatif'], $data['nama_alternatif'], $data['id_alternatif']);
    return $stmt->execute();
}

// Fungsi untuk menghapus alternatif
function deleteAlternatif($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM alternatif WHERE id_alternatif = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>