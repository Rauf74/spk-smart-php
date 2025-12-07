<?php
// Fungsi untuk mendapatkan daftar siswa yang sudah mengisi penilaian
function getSiswaWithPenilaian($conn) {
    $result = $conn->query("SELECT DISTINCT u.id_user, u.nama_user, u.nis
                           FROM users u
                           JOIN penilaian p ON u.id_user = p.id_user
                           WHERE u.role = 'Siswa'
                           ORDER BY u.nama_user");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan semua data alternatif dengan status penilaian berdasarkan id_user
function getAllPenilaianByUser($conn, $id_user) {
    $stmt = $conn->prepare("SELECT a.id_alternatif, a.nama_alternatif,
                           (SELECT COUNT(*) FROM penilaian p WHERE p.id_alternatif = a.id_alternatif AND p.id_user = ?) as status_penilaian
                           FROM alternatif a
                           ORDER BY a.id_alternatif");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan data penilaian berdasarkan id_alternatif dan id_user
function getPenilaianByAlternatifAndUser($conn, $id_alternatif, $id_user) {
    $stmt = $conn->prepare("SELECT p.id_penilaian, p.id_user, p.id_alternatif, p.id_kriteria, p.id_pertanyaan, p.id_subkriteria, p.jawaban,
                           u.nama_user, u.nis,
                           k.kode_kriteria, k.nama_kriteria,
                           s.nama_subkriteria, s.nilai,
                           pt.teks_pertanyaan
                           FROM penilaian p
                           JOIN users u ON p.id_user = u.id_user
                           JOIN kriteria k ON p.id_kriteria = k.id_kriteria
                           JOIN subkriteria s ON p.id_subkriteria = s.id_subkriteria
                           JOIN pertanyaan pt ON p.id_pertanyaan = pt.id_pertanyaan
                           WHERE p.id_alternatif = ? AND p.id_user = ?
                           ORDER BY k.kode_kriteria, p.id_pertanyaan");
    $stmt->bind_param("ii", $id_alternatif, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $raw_data = [];
    while ($row = $result->fetch_assoc()) {
        $raw_data[] = $row;
    }

    $grouped_data = [];
    foreach ($raw_data as $row) {
        $id_kriteria = $row['id_kriteria'];
        if (!isset($grouped_data[$id_kriteria])) {
            $grouped_data[$id_kriteria] = [
                'id_user' => $row['id_user'],
                'nama_user' => $row['nama_user'],
                'nis' => $row['nis'],
                'id_alternatif' => $row['id_alternatif'],
                'id_kriteria' => $id_kriteria,
                'kode_kriteria' => $row['kode_kriteria'],
                'nama_kriteria' => $row['nama_kriteria'],
                'jawaban_list' => [],
                'rata_rata' => 0,
                'nama_subkriteria' => '',
                'nilai' => 0
            ];
        }
        $grouped_data[$id_kriteria]['jawaban_list'][] = [
            'id_pertanyaan' => $row['id_pertanyaan'],
            'teks_pertanyaan' => $row['teks_pertanyaan'],
            'id_subkriteria' => $row['id_subkriteria'],
            'nama_subkriteria' => $row['nama_subkriteria'],
            'jawaban' => $row['jawaban']
        ];
    }

    foreach ($grouped_data as &$group) {
        $jawaban_values = array_column($group['jawaban_list'], 'jawaban');
        $group['rata_rata'] = array_sum($jawaban_values) / count($jawaban_values);

        $sub_stmt = $conn->prepare("SELECT nama_subkriteria, nilai
                                   FROM subkriteria
                                   WHERE id_kriteria = ?
                                   ORDER BY ABS(nilai - ?)
                                   LIMIT 1");
        $sub_stmt->bind_param("id", $group['id_kriteria'], $group['rata_rata']);
        $sub_stmt->execute();
        $sub_result = $sub_stmt->get_result();
        if ($sub_row = $sub_result->fetch_assoc()) {
            $group['nama_subkriteria'] = $sub_row['nama_subkriteria'];
            $group['nilai'] = $sub_row['nilai'];
        }
    }

    return array_values($grouped_data);
}

// Fungsi untuk menghapus penilaian berdasarkan alternatif dan user
function deletePenilaianByAlternatifAndUser($conn, $id_alternatif, $id_user) {
    $stmt = $conn->prepare("DELETE FROM penilaian WHERE id_alternatif = ? AND id_user = ?");
    $stmt->bind_param("ii", $id_alternatif, $id_user);
    return $stmt->execute();
}

// Fungsi untuk mendapatkan pertanyaan berdasarkan id_alternatif
function getPertanyaanByAlternatif($conn, $id_alternatif) {
    $stmt = $conn->prepare("SELECT p.id_pertanyaan, p.id_kriteria, p.id_alternatif, p.teks_pertanyaan, k.nama_kriteria
                           FROM pertanyaan p
                           JOIN kriteria k ON p.id_kriteria = k.id_kriteria
                           WHERE p.id_alternatif = ?
                           ORDER BY k.nama_kriteria, p.id_pertanyaan");
    $stmt->bind_param("i", $id_alternatif);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan subkriteria berdasarkan id_kriteria
function getSubkriteriaByKriteria($conn, $id_kriteria) {
    $stmt = $conn->prepare("SELECT id_subkriteria, id_kriteria, nama_subkriteria, nilai
                           FROM subkriteria
                           WHERE id_kriteria = ?
                           ORDER BY nilai");
    $stmt->bind_param("i", $id_kriteria);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk menyimpan penilaian
function savePenilaian($conn, $penilaianData, $id_user) {
    $id_alternatif = $penilaianData[0]['id_alternatif'];
    $deleteStmt = $conn->prepare("DELETE FROM penilaian WHERE id_user = ? AND id_alternatif = ?");
    $deleteStmt->bind_param("ii", $id_user, $id_alternatif);
    $deleteStmt->execute();

    $insertStmt = $conn->prepare("INSERT INTO penilaian (id_user, id_alternatif, id_kriteria, id_pertanyaan, id_subkriteria, jawaban)
                                 VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($penilaianData as $data) {
        $insertStmt->bind_param("iiiidd", $id_user, $data['id_alternatif'], $data['id_kriteria'], $data['id_pertanyaan'], $data['id_subkriteria'], $data['jawaban']);
        $insertStmt->execute();
    }
    return true;
}
?>