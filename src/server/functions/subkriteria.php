<?php
// Fungsi untuk mendapatkan semua subkriteria dengan join ke tabel kriteria
function getAllSubkriteria($conn) {
    $result = $conn->query("
        SELECT s.id_subkriteria, s.id_kriteria, k.nama_kriteria, s.nama_subkriteria, s.nilai
        FROM subkriteria s
        JOIN kriteria k ON s.id_kriteria = k.id_kriteria
        ORDER BY s.id_kriteria, s.id_subkriteria
    ");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan subkriteria berdasarkan id_kriteria (untuk menampilkan per kriteria)
function getSubkriteriaByKriteria($conn, $id_kriteria) {
    $stmt = $conn->prepare("
        SELECT s.id_subkriteria, s.id_kriteria, k.nama_kriteria, s.nama_subkriteria, s.nilai
        FROM subkriteria s
        JOIN kriteria k ON s.id_kriteria = k.id_kriteria
        WHERE s.id_kriteria = ?
    ");
    $stmt->bind_param("i", $id_kriteria);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

function getSubkriteriaById($conn, $id) {
    $stmt = $conn->prepare("
        SELECT s.id_subkriteria, s.id_kriteria, k.nama_kriteria, s.nama_subkriteria, s.nilai
        FROM subkriteria s
        JOIN kriteria k ON s.id_kriteria = k.id_kriteria
        WHERE s.id_subkriteria = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk memeriksa apakah nilai sudah ada untuk kriteria tertentu (kecuali untuk edit)
function isNilaiDuplicate($conn, $id_kriteria, $nilai, $id_subkriteria = null) {
    $query = "SELECT COUNT(*) as count FROM subkriteria WHERE id_kriteria = ? AND nilai = ?";
    $params = [$id_kriteria, $nilai];
    $types = "id";

    if ($id_subkriteria) {
        $query .= " AND id_subkriteria != ?";
        $params[] = $id_subkriteria;
        $types .= "i";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}

// Fungsi untuk menambah subkriteria baru
function createSubkriteria($conn, $data) {
    if (isNilaiDuplicate($conn, $data['id_kriteria'], $data['nilai'])) {
        return false; // Gagal jika nilai duplikat
    }
    $stmt = $conn->prepare("INSERT INTO subkriteria (id_kriteria, nama_subkriteria, nilai) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $data['id_kriteria'], $data['nama_subkriteria'], $data['nilai']);
    return $stmt->execute();
}

// Fungsi untuk memperbarui subkriteria
function updateSubkriteria($conn, $data) {
    if (isNilaiDuplicate($conn, $data['id_kriteria'], $data['nilai'], $data['id_subkriteria'])) {
        return false; // Gagal jika nilai duplikat (kecuali nilai asli)
    }
    $stmt = $conn->prepare("UPDATE subkriteria SET id_kriteria = ?, nama_subkriteria = ?, nilai = ? WHERE id_subkriteria = ?");
    $stmt->bind_param("isdi", $data['id_kriteria'], $data['nama_subkriteria'], $data['nilai'], $data['id_subkriteria']);
    return $stmt->execute();
}

// Fungsi untuk menghapus subkriteria
function deleteSubkriteria($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM subkriteria WHERE id_subkriteria = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>