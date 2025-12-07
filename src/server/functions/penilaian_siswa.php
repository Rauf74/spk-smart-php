<?php
// Fungsi untuk mendapatkan semua data alternatif dengan status penilaian berdasarkan id_user (Siswa)
function getAllPenilaianByUser($conn, $id_user) {
    $query = "SELECT a.id_alternatif, a.nama_alternatif, 
              (SELECT COUNT(*) FROM penilaian p WHERE p.id_alternatif = a.id_alternatif AND p.id_user = ?) as status_penilaian
              FROM alternatif a
              ORDER BY a.id_alternatif";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan data penilaian berdasarkan id_alternatif dan id_user (Siswa)
function getPenilaianByAlternatifAndUser($conn, $id_alternatif, $id_user) {
    // Ambil semua jawaban per pertanyaan untuk id_alternatif dan id_user
    $query = "SELECT p.id_penilaian, p.id_user, p.id_alternatif, p.id_kriteria, p.id_pertanyaan, p.id_subkriteria, p.jawaban,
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
              ORDER BY k.kode_kriteria, p.id_pertanyaan";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $id_alternatif, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $raw_data = [];
    while ($row = $result->fetch_assoc()) {
        $raw_data[] = $row;
    }

    // Kelompokkan data berdasarkan kriteria dan hitung rata-rata jawaban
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

    // Hitung rata-rata jawaban per kriteria dan tentukan nama_subkriteria
    foreach ($grouped_data as &$group) {
        $jawaban_values = array_column($group['jawaban_list'], 'jawaban');
        $group['rata_rata'] = array_sum($jawaban_values) / count($jawaban_values);

        // Tentukan nama_subkriteria berdasarkan rata-rata
        $subkriteria_query = "SELECT nama_subkriteria, nilai
                              FROM subkriteria
                              WHERE id_kriteria = ?
                              ORDER BY ABS(nilai - ?)
                              LIMIT 1";
        $sub_stmt = $conn->prepare($subkriteria_query);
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

// Fungsi untuk mendapatkan pertanyaan berdasarkan alternatif (Siswa)
function getPertanyaanByAlternatif($conn, $id_alternatif) {
    $query = "SELECT p.id_pertanyaan, p.id_kriteria, k.nama_kriteria, p.id_alternatif, a.nama_alternatif, p.teks_pertanyaan
              FROM pertanyaan p
              JOIN kriteria k ON p.id_kriteria = k.id_kriteria
              JOIN alternatif a ON p.id_alternatif = a.id_alternatif
              WHERE p.id_alternatif = ?
              ORDER BY p.id_kriteria, p.id_pertanyaan";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_alternatif);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan subkriteria berdasarkan id_kriteria (Siswa)
function getSubkriteriaByKriteria($conn, $id_kriteria) {
    $query = "SELECT id_subkriteria, nama_subkriteria, nilai FROM subkriteria WHERE id_kriteria = ? ORDER BY nilai";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_kriteria);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk menyimpan penilaian (batch) (Siswa)
function savePenilaian($conn, $penilaian_data, $id_user) {
    $success = true;
    
    $conn->begin_transaction();
    
    try {
        foreach ($penilaian_data as $data) {
            $id_alternatif = $data['id_alternatif'];
            $id_kriteria = $data['id_kriteria'];
            $id_pertanyaan = $data['id_pertanyaan'];
            $id_subkriteria = $data['id_subkriteria'];
            $jawaban = $data['jawaban'];
            
            $check_query = "SELECT id_penilaian FROM penilaian 
                           WHERE id_user = ? AND id_alternatif = ? AND id_kriteria = ? AND id_pertanyaan = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("iiii", $id_user, $id_alternatif, $id_kriteria, $id_pertanyaan);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $update_query = "UPDATE penilaian SET id_subkriteria = ?, jawaban = ? WHERE id_penilaian = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("idi", $id_subkriteria, $jawaban, $row['id_penilaian']);
                $success = $update_stmt->execute() && $success;
            } else {
                $insert_query = "INSERT INTO penilaian (id_user, id_alternatif, id_kriteria, id_pertanyaan, id_subkriteria, jawaban) 
                                 VALUES (?, ?, ?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bind_param("iiiiid", $id_user, $id_alternatif, $id_kriteria, $id_pertanyaan, $id_subkriteria, $jawaban);
                $success = $insert_stmt->execute() && $success;
            }
        }
        
        if ($success) {
            $conn->commit();
        } else {
            $conn->rollback();
        }
        
        return $success;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}
?>