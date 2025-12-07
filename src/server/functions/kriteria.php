<?php
// Fungsi untuk mendapatkan semua kriteria
function getAllKriteria($conn) {
    $result = $conn->query("SELECT * FROM kriteria");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk menghitung total bobot kriteria
function getTotalBobot($conn) {
    $result = $conn->query("SELECT SUM(bobot) as total_bobot FROM kriteria");
    $row = $result->fetch_assoc();
    return $row['total_bobot'] ?? 0;
}

// Fungsi untuk mendapatkan bobot lama berdasarkan ID
function getOldBobot($conn, $id_kriteria) {
    $stmt = $conn->prepare("SELECT bobot FROM kriteria WHERE id_kriteria = ?");
    $stmt->bind_param("i", $id_kriteria);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['bobot'] ?? 0;
}

// Fungsi untuk memeriksa apakah kode_kriteria atau nama_kriteria sudah digunakan
function isKodeOrNamaKriteriaExists($conn, $kode_kriteria, $nama_kriteria, $id_kriteria = null) {
    $query = "SELECT COUNT(*) as count FROM kriteria WHERE (kode_kriteria = ? OR nama_kriteria = ?)";
    $params = [$kode_kriteria, $nama_kriteria];
    $types = "ss";

    if ($id_kriteria !== null) {
        $query .= " AND id_kriteria != ?";
        $params[] = $id_kriteria;
        $types .= "i";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}

// Fungsi untuk menambah kriteria baru
function createKriteria($conn, $data) {
    $totalBobot = getTotalBobot($conn);
    $bobot = floatval($data['bobot']);
    if ($totalBobot + $bobot > 100) {
        return false;
    }
    if (isKodeOrNamaKriteriaExists($conn, $data['kode_kriteria'], $data['nama_kriteria'])) {
        return false;
    }
    $stmt = $conn->prepare("INSERT INTO kriteria (kode_kriteria, nama_kriteria, jenis, bobot) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $data['kode_kriteria'], $data['nama_kriteria'], $data['jenis'], $bobot);
    return $stmt->execute();
}

// Fungsi untuk memperbarui kriteria
function updateKriteria($conn, $data) {
    $totalBobot = getTotalBobot($conn);
    $oldBobot = getOldBobot($conn, $data['id_kriteria']);
    $newBobot = floatval($data['bobot']);
    if (($totalBobot - $oldBobot + $newBobot) > 100) {
        return false;
    }
    if (isKodeOrNamaKriteriaExists($conn, $data['kode_kriteria'], $data['nama_kriteria'], $data['id_kriteria'])) {
        return false;
    }
    $stmt = $conn->prepare("UPDATE kriteria SET kode_kriteria = ?, nama_kriteria = ?, jenis = ?, bobot = ? WHERE id_kriteria = ?");
    $stmt->bind_param("sssdi", $data['kode_kriteria'], $data['nama_kriteria'], $data['jenis'], $newBobot, $data['id_kriteria']);
    return $stmt->execute();
}

// Fungsi untuk menghapus kriteria
function deleteKriteria($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM kriteria WHERE id_kriteria = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>