<?php
// Fungsi untuk mendapatkan semua pertanyaan dengan join ke tabel kriteria dan alternatif
function getAllPertanyaan($conn) {
    $result = $conn->query("
        SELECT p.id_pertanyaan, p.id_kriteria, k.nama_kriteria, p.id_alternatif, a.nama_alternatif, p.teks_pertanyaan
        FROM pertanyaan p
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        JOIN alternatif a ON p.id_alternatif = a.id_alternatif
        ORDER BY p.id_alternatif, p.id_kriteria
    ");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan pertanyaan berdasarkan id_alternatif (untuk menampilkan per Prodi)
function getPertanyaanByAlternatif($conn, $id_alternatif) {
    $stmt = $conn->prepare("
        SELECT p.id_pertanyaan, p.id_kriteria, k.nama_kriteria, p.id_alternatif, a.nama_alternatif, p.teks_pertanyaan
        FROM pertanyaan p
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        JOIN alternatif a ON p.id_alternatif = a.id_alternatif
        WHERE p.id_alternatif = ?
    ");
    $stmt->bind_param("i", $id_alternatif);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan detail pertanyaan berdasarkan id
function getPertanyaanById($conn, $id) {
    $stmt = $conn->prepare("
        SELECT p.id_pertanyaan, p.id_kriteria, k.nama_kriteria, p.id_alternatif, a.nama_alternatif, p.teks_pertanyaan
        FROM pertanyaan p
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        JOIN alternatif a ON p.id_alternatif = a.id_alternatif
        WHERE p.id_pertanyaan = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk memeriksa apakah teks_pertanyaan sudah ada untuk id_kriteria dan id_alternatif
function isTeksPertanyaanExists($conn, $id_kriteria, $id_alternatif, $teks_pertanyaan, $id_pertanyaan = null) {
    $query = "SELECT COUNT(*) as count FROM pertanyaan WHERE id_kriteria = ? AND id_alternatif = ? AND teks_pertanyaan = ?";
    $params = [$id_kriteria, $id_alternatif, $teks_pertanyaan];
    $types = "iis";

    if ($id_pertanyaan !== null) {
        $query .= " AND id_pertanyaan != ?";
        $params[] = $id_pertanyaan;
        $types .= "i";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}

// Fungsi untuk menambah pertanyaan baru
function createPertanyaan($conn, $data) {
    if (isTeksPertanyaanExists($conn, $data['id_kriteria'], $data['id_alternatif'], $data['teks_pertanyaan'])) {
        return false;
    }
    $stmt = $conn->prepare("INSERT INTO pertanyaan (id_kriteria, id_alternatif, teks_pertanyaan) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $data['id_kriteria'], $data['id_alternatif'], $data['teks_pertanyaan']);
    return $stmt->execute();
}

// Fungsi untuk memperbarui pertanyaan
function updatePertanyaan($conn, $data) {
    if (isTeksPertanyaanExists($conn, $data['id_kriteria'], $data['id_alternatif'], $data['teks_pertanyaan'], $data['id_pertanyaan'])) {
        return false;
    }
    $stmt = $conn->prepare("UPDATE pertanyaan SET id_kriteria = ?, id_alternatif = ?, teks_pertanyaan = ? WHERE id_pertanyaan = ?");
    $stmt->bind_param("iisi", $data['id_kriteria'], $data['id_alternatif'], $data['teks_pertanyaan'], $data['id_pertanyaan']);
    return $stmt->execute();
}

// Fungsi untuk menghapus pertanyaan
function deletePertanyaan($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM pertanyaan WHERE id_pertanyaan = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Fungsi untuk mendapatkan daftar kriteria (untuk dropdown)
function getKriteriaOptions($conn) {
    $result = $conn->query("SELECT id_kriteria, nama_kriteria FROM kriteria");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan daftar alternatif (untuk dropdown)
function getAlternatifOptions($conn) {
    $result = $conn->query("SELECT id_alternatif, nama_alternatif FROM alternatif");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}
?>