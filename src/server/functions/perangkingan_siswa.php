<?php
// Include file perhitungan untuk menggunakan fungsi-fungsi yang sudah ada
require_once 'perhitungan_siswa.php';

// Fungsi untuk mendapatkan ranking alternatif berdasarkan id_user dari sesi Siswa
function getRankingAlternatif($conn, $id_user) {
    $nilaiAkhir = getNilaiAkhirAlternatif($conn, $id_user);
    
    // Urutkan berdasarkan nilai akhir tertinggi untuk ranking
    usort($nilaiAkhir, function($a, $b) {
        return $b['nilai_akhir'] <=> $a['nilai_akhir'];
    });
    
    // Data sudah diurutkan dari nilai akhir tertinggi, jadi ranking 1 adalah yang pertama
    $ranking = [];
    foreach ($nilaiAkhir as $index => $alternatif) {
        $ranking[] = [
            'ranking' => $index + 1,
            'id_alternatif' => $alternatif['id_alternatif'],
            'kode_alternatif' => $alternatif['kode_alternatif'],
            'nama_alternatif' => $alternatif['nama_alternatif'],
            'nilai_akhir' => $alternatif['nilai_akhir']
        ];
    }
    
    return $ranking;
}

// Fungsi untuk mendapatkan alternatif terbaik (ranking 1) berdasarkan id_user dari sesi Siswa
function getAlternatifTerbaik($conn, $id_user) {
    $ranking = getRankingAlternatif($conn, $id_user);
    
    if (!empty($ranking)) {
        return $ranking[0]; // Alternatif dengan ranking tertinggi
    }
    
    return null;
}

// Fungsi untuk mendapatkan data perangkingan hasil akhir dengan format tabel berdasarkan id_user dari sesi Siswa
function getDataPerangkingan($conn, $id_user) {
    // Gunakan fungsi getRankingAlternatif yang sudah dimodifikasi
    $ranking = getRankingAlternatif($conn, $id_user);
    
    // Jika tidak ada data, kembalikan array kosong
    if (empty($ranking)) {
        return [];
    }
    
    // Format data untuk tabel perangkingan
    $perangkingan = [];
    foreach ($ranking as $data) {
        $perangkingan[] = [
            'no' => $data['ranking'],
            'id_alternatif' => $data['id_alternatif'],
            'kode_alternatif' => $data['kode_alternatif'],
            'nama_alternatif' => $data['nama_alternatif'],
            'nilai_akhir' => $data['nilai_akhir'],
            'keterangan' => 'Rank ' . $data['ranking']
        ];
    }
    
    return $perangkingan;
}

// Fungsi untuk mendapatkan alternatif dengan ranking tertentu berdasarkan id_user dari sesi Siswa
function getAlternatifByRank($conn, $id_user, $rank) {
    $perangkingan = getDataPerangkingan($conn, $id_user);
    
    // Cari alternatif dengan ranking yang diminta
    foreach ($perangkingan as $data) {
        if ($data['no'] == $rank) {
            return $data;
        }
    }
    
    return null;
}

// Fungsi untuk mendapatkan total jumlah alternatif yang dirangking berdasarkan id_user dari sesi Siswa
function getTotalAlternatifRanking($conn, $id_user) {
    $perangkingan = getDataPerangkingan($conn, $id_user);
    return count($perangkingan);
}

// Fungsi untuk memeriksa apakah ada data perangkingan berdasarkan id_user dari sesi Siswa
function hasDataPerangkingan($conn, $id_user) {
    $total = getTotalAlternatifRanking($conn, $id_user);
    return $total > 0;
}

// Fungsi untuk mendapatkan statistik perangkingan berdasarkan id_user dari sesi Siswa
function getStatistikPerangkingan($conn, $id_user) {
    $perangkingan = getDataPerangkingan($conn, $id_user);
    
    if (empty($perangkingan)) {
        return [
            'total_alternatif' => 0,
            'nilai_tertinggi' => 0,
            'nilai_terendah' => 0,
            'rata_rata' => 0
        ];
    }
    
    // Ambil semua nilai akhir
    $nilaiAkhirArray = array_column($perangkingan, 'nilai_akhir');
    
    // Hitung statistik
    $totalAlternatif = count($perangkingan);
    $nilaiTertinggi = max($nilaiAkhirArray);
    $nilaiTerendah = min($nilaiAkhirArray);
    $rataRata = array_sum($nilaiAkhirArray) / $totalAlternatif;
    
    return [
        'total_alternatif' => $totalAlternatif,
        'nilai_tertinggi' => round($nilaiTertinggi, 4),
        'nilai_terendah' => round($nilaiTerendah, 4),
        'rata_rata' => round($rataRata, 4)
    ];
}

// Fungsi untuk mendapatkan perangkingan dalam format untuk DataTables berdasarkan id_user dari sesi Siswa
function getDataPerangkinganForDataTables($conn, $id_user) {
    $perangkingan = getDataPerangkingan($conn, $id_user);
    
    // Format data untuk DataTables
    $result = [
        'data' => $perangkingan,
        'recordsTotal' => count($perangkingan),
        'recordsFiltered' => count($perangkingan)
    ];
    
    return $result;
}

// Fungsi baru untuk mengambil info satu user berdasarkan ID
function getUserInfo($conn, $id_user) {
    if (!$id_user) {
        return null;
    }
    $stmt = $conn->prepare("SELECT nama_user FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result->fetch_assoc();
}
?>