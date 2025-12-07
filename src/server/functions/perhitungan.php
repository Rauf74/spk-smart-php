<?php
// Fungsi untuk mendapatkan semua kriteria untuk perhitungan
function getKriteriaForPerhitungan($conn) {
    $result = $conn->query("SELECT id_kriteria, kode_kriteria, nama_kriteria, jenis FROM kriteria ORDER BY kode_kriteria");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan daftar kriteria (header)
function getKriteriaList($conn) {
    $result = $conn->query("SELECT id_kriteria, kode_kriteria, nama_kriteria FROM kriteria ORDER BY kode_kriteria");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan data kriteria, bobot, dan normalisasi dalam satu array
function getCombinedKriteriaData($conn) {
    $totalBobotResult = $conn->query("SELECT SUM(bobot) as total_bobot FROM kriteria");
    $totalBobot = $totalBobotResult->fetch_assoc()['total_bobot'];
    
    $result = $conn->query("SELECT id_kriteria, kode_kriteria, nama_kriteria, jenis, bobot FROM kriteria ORDER BY kode_kriteria");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $normalisasi = $totalBobot > 0 ? round($row['bobot'] / $totalBobot, 4) : 0;
        $row['normalisasi'] = $normalisasi;
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk mendapatkan detail kriteria berdasarkan ID
function getKriteriaById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM kriteria WHERE id_kriteria = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk mendapatkan jumlah total kriteria
function getTotalKriteria($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM kriteria");
    $row = $result->fetch_assoc();
    return $row['total'];
}

// Fungsi untuk mendapatkan jumlah total alternatif
function getTotalAlternatif($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM alternatif");
    $row = $result->fetch_assoc();
    return $row['total'];
}

// Fungsi untuk mendapatkan total bobot kriteria
function getTotalBobotKriteria($conn) {
    $result = $conn->query("SELECT SUM(bobot) as total_bobot FROM kriteria");
    $row = $result->fetch_assoc();
    return $row['total_bobot'] ?? 0;
}

// Fungsi untuk mendapatkan nilai kriteria untuk setiap alternatif berdasarkan id_user
function getNilaiKriteriaAlternatif($conn, $id_user) {
    $alternatifQuery = "SELECT id_alternatif, kode_alternatif, nama_alternatif FROM alternatif ORDER BY kode_alternatif";
    $alternatifResult = $conn->query($alternatifQuery);
    
    $kriteriaQuery = "SELECT id_kriteria, kode_kriteria FROM kriteria ORDER BY kode_kriteria";
    $kriteriaResult = $conn->query($kriteriaQuery);
    
    $kriteriaList = [];
    while ($kriteria = $kriteriaResult->fetch_assoc()) {
        $kriteriaList[] = $kriteria;
    }
    
    $result = [];
    while ($alternatif = $alternatifResult->fetch_assoc()) {
        $row = [
            'id_alternatif' => $alternatif['id_alternatif'],
            'kode_alternatif' => $alternatif['kode_alternatif'],
            'nama_alternatif' => $alternatif['nama_alternatif']
        ];
        
        foreach ($kriteriaList as $kriteria) {
            // Ambil semua jawaban untuk alternatif, kriteria, dan user tertentu
            $nilaiQuery = "
                SELECT jawaban 
                FROM penilaian 
                WHERE id_alternatif = ? AND id_kriteria = ? AND id_user = ?
            ";
            $stmt = $conn->prepare($nilaiQuery);
            $stmt->bind_param("iii", $alternatif['id_alternatif'], $kriteria['id_kriteria'], $id_user);
            $stmt->execute();
            $nilaiResult = $stmt->get_result();
            
            $jawabanList = [];
            while ($nilaiRow = $nilaiResult->fetch_assoc()) {
                $jawabanList[] = (float)$nilaiRow['jawaban'];
            }
            
            // Hitung rata-rata jawaban
            if (count($jawabanList) > 0) {
                $rataRata = array_sum($jawabanList) / count($jawabanList);
                $row[$kriteria['kode_kriteria']] = round($rataRata, 2);
            } else {
                $row[$kriteria['kode_kriteria']] = 0;
            }
        }
        
        $result[] = $row;
    }
    
    return $result;
}

// Fungsi untuk mendapatkan total normalisasi bobot kriteria
function getTotalNormalisasiBobot($conn) {
    $data = getCombinedKriteriaData($conn);
    $totalNormalisasi = 0;
    foreach ($data as $row) {
        $totalNormalisasi += $row['normalisasi'];
    }
    return round($totalNormalisasi, 4);
}

// Fungsi untuk mendapatkan nilai utility untuk setiap alternatif berdasarkan id_user
function getNilaiUtilityAlternatif($conn, $id_user) {
    $query = "
        SELECT 
            a.id_alternatif,
            a.kode_alternatif,
            a.nama_alternatif,
            k.id_kriteria,
            k.kode_kriteria,
            k.nama_kriteria,
            k.jenis,
            s.nilai as nilai_subkriteria
        FROM penilaian p
        JOIN alternatif a ON p.id_alternatif = a.id_alternatif
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        JOIN subkriteria s ON p.id_subkriteria = s.id_subkriteria
        WHERE p.id_user = ?
        ORDER BY a.kode_alternatif, k.kode_kriteria
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    $kriteriaData = [];
    
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        $kriteriaData[$row['id_kriteria']][] = $row['nilai_subkriteria'];
    }
    
    $kriteriaMinMax = [];
    foreach ($kriteriaData as $idKriteria => $nilaiArray) {
        $kriteriaMinMax[$idKriteria] = [
            'min' => min($nilaiArray),
            'max' => max($nilaiArray)
        ];
    }
    
    $groupedResult = [];
    foreach ($data as $row) {
        $idAlternatif = $row['id_alternatif'];
        $idKriteria = $row['id_kriteria'];
        $nilai = $row['nilai_subkriteria'];
        $jenis = $row['jenis'];
        $min = $kriteriaMinMax[$idKriteria]['min'];
        $max = $kriteriaMinMax[$idKriteria]['max'];
        
        if ($max == $min) {
            $utility = 1;
        } else {
            if ($jenis == 'Benefit') {
                $utility = ($nilai - $min) / ($max - $min);
            } else {
                $utility = ($max - $nilai) / ($max - $min);
            }
        }
        
        if (!isset($groupedResult[$idAlternatif])) {
            $groupedResult[$idAlternatif] = [
                'id_alternatif' => $row['id_alternatif'],
                'kode_alternatif' => $row['kode_alternatif'],
                'nama_alternatif' => $row['nama_alternatif']
            ];
        }
        
        $groupedResult[$idAlternatif][$row['kode_kriteria']] = round($utility, 4);
    }
    
    return array_values($groupedResult);
}

// Fungsi untuk mendapatkan data utility dalam format raw berdasarkan id_user
function getRawUtilityData($conn, $id_user) {
    $query = "
        SELECT 
            a.id_alternatif,
            a.kode_alternatif,
            a.nama_alternatif,
            k.id_kriteria,
            k.kode_kriteria,
            k.nama_kriteria,
            k.jenis,
            s.nilai as nilai_subkriteria
        FROM penilaian p
        JOIN alternatif a ON p.id_alternatif = a.id_alternatif
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        JOIN subkriteria s ON p.id_subkriteria = s.id_subkriteria
        WHERE p.id_user = ?
        ORDER BY a.kode_alternatif, k.kode_kriteria
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    $kriteriaData = [];
    
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        $kriteriaData[$row['id_kriteria']][] = $row['nilai_subkriteria'];
    }
    
    $kriteriaMinMax = [];
    foreach ($kriteriaData as $idKriteria => $nilaiArray) {
        $kriteriaMinMax[$idKriteria] = [
            'min' => min($nilaiArray),
            'max' => max($nilaiArray)
        ];
    }
    
    $utilityData = [];
    foreach ($data as $row) {
        $idKriteria = $row['id_kriteria'];
        $nilai = $row['nilai_subkriteria'];
        $jenis = $row['jenis'];
        $min = $kriteriaMinMax[$idKriteria]['min'];
        $max = $kriteriaMinMax[$idKriteria]['max'];
        
        if ($max == $min) {
            $utility = 1;
        } else {
            if ($jenis == 'Benefit') {
                $utility = ($nilai - $min) / ($max - $min);
            } else {
                $utility = ($max - $nilai) / ($max - $min);
            }
        }
        
        $utilityData[] = [
            'id_alternatif' => $row['id_alternatif'],
            'kode_alternatif' => $row['kode_alternatif'],
            'nama_alternatif' => $row['nama_alternatif'],
            'id_kriteria' => $row['id_kriteria'],
            'kode_kriteria' => $row['kode_kriteria'],
            'nama_kriteria' => $row['nama_kriteria'],
            'jenis' => $row['jenis'],
            'nilai_subkriteria' => $row['nilai_subkriteria'],
            'min_kriteria' => $min,
            'max_kriteria' => $max,
            'nilai_utility' => round($utility, 4)
        ];
    }
    
    return $utilityData;
}

// Fungsi untuk mendapatkan nilai akhir untuk setiap alternatif berdasarkan id_user
function getNilaiAkhirAlternatif($conn, $id_user) {
    $utilityData = getNilaiUtilityAlternatif($conn, $id_user);
    $bobotNormalisasi = getCombinedKriteriaData($conn);
    $kriteriaList = getKriteriaList($conn);
    
    $bobotMap = [];
    foreach ($bobotNormalisasi as $bobot) {
        $bobotMap[$bobot['kode_kriteria']] = $bobot['normalisasi'];
    }
    
    $result = [];
    foreach ($utilityData as $index => $alternatif) {
        $row = [
            'no' => $index + 1,
            'id_alternatif' => $alternatif['id_alternatif'],
            'kode_alternatif' => $alternatif['kode_alternatif'],
            'nama_alternatif' => $alternatif['nama_alternatif']
        ];
        
        $nilaiAkhirTotal = 0;
        
        foreach ($kriteriaList as $kriteria) {
            $kodeKriteria = $kriteria['kode_kriteria'];
            $utility = isset($alternatif[$kodeKriteria]) ? $alternatif[$kodeKriteria] : 0;
            $normalisasi = isset($bobotMap[$kodeKriteria]) ? $bobotMap[$kodeKriteria] : 0;
            $uiAi = $utility * $normalisasi;
            
            $row[$kodeKriteria] = round($uiAi, 4);
            $nilaiAkhirTotal += $uiAi;
        }
        
        $row['nilai_akhir'] = round($nilaiAkhirTotal, 4);
        $result[] = $row;
    }
    
    return $result;
}
?>