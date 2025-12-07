<?php
// File: query-dashboard.php
// Berisi semua query untuk dashboard dinamis

require_once '../server/config/db.php';

// --- Query untuk Statistik Cards (Tetap Sama) ---
$total_kriteria = $conn->query("SELECT COUNT(*) as total FROM kriteria")->fetch_assoc()['total'];
$total_subkriteria = $conn->query("SELECT COUNT(*) as total FROM subkriteria")->fetch_assoc()['total'];
$total_alternatif = $conn->query("SELECT COUNT(*) as total FROM alternatif")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// Untuk total penilaian, kita hitung siswa yang sudah menyelesaikan penilaian
$total_penilaian = $conn->query("SELECT COUNT(DISTINCT id_user) as total FROM penilaian")->fetch_assoc()['total'];

// Total Siswa Query
$total_siswa_query = "SELECT COUNT(*) as total FROM users WHERE role = 'Siswa'";
$total_siswa = $conn->query($total_siswa_query)->fetch_assoc()['total'];


// --- Query untuk Grafik (Tetap Sama) ---

// Grafik Distribusi Jenis Kriteria
$result_kriteria_jenis = $conn->query("SELECT jenis, COUNT(*) as jumlah FROM kriteria GROUP BY jenis");
$kriteria_jenis_data = [];
if ($result_kriteria_jenis && $result_kriteria_jenis->num_rows > 0) {
    while ($row = $result_kriteria_jenis->fetch_assoc()) {
        $kriteria_jenis_data[] = ['jenis' => $row['jenis'], 'jumlah' => intval($row['jumlah'])];
    }
} else {
    $kriteria_jenis_data = [['jenis' => 'Benefit', 'jumlah' => 0], ['jenis' => 'Cost', 'jumlah' => 0]];
}

// Grafik Bobot Kriteria
$result_bobot_kriteria = $conn->query("SELECT nama_kriteria, CAST(bobot AS DECIMAL(10,2)) as bobot FROM kriteria ORDER BY bobot DESC");
$bobot_kriteria_data = [];
while ($row = $result_bobot_kriteria->fetch_assoc()) {
    $bobot_kriteria_data[] = ['nama_kriteria' => $row['nama_kriteria'], 'bobot' => floatval($row['bobot'])];
}

// --- Query untuk Informasi Tambahan (Tetap Sama) ---
$result_avg_bobot = $conn->query("SELECT AVG(bobot) as avg_bobot FROM kriteria");
$avg_bobot = round($result_avg_bobot->fetch_assoc()['avg_bobot'] ?? 0, 2);


// --- Query untuk Program Studi Terbaru (Tetap Sama) ---
$result_alternatif_terbaru = $conn->query("SELECT * FROM alternatif ORDER BY id_alternatif DESC LIMIT 4");
$alternatif_terbaru = [];
while ($row = $result_alternatif_terbaru->fetch_assoc()) {
    $alternatif_terbaru[] = $row;
}


// --- [IMPROVEMENT] Query Dinamis untuk Aktivitas Terbaru ---
$query_recent_activities = "
    (SELECT 'user_baru' as type, id_user as id, nama_user as detail, id_user as sort_key FROM users ORDER BY id_user DESC LIMIT 5)
    UNION ALL
    (SELECT 'kriteria_baru' as type, id_kriteria as id, nama_kriteria as detail, id_kriteria as sort_key FROM kriteria ORDER BY id_kriteria DESC LIMIT 5)
    UNION ALL
    (SELECT 'alternatif_baru' as type, id_alternatif as id, nama_alternatif as detail, id_alternatif as sort_key FROM alternatif ORDER BY id_alternatif DESC LIMIT 5)
    UNION ALL
    (SELECT 'penilaian_selesai' as type, p.id_user as id, u.nama_user as detail, MAX(p.id_penilaian) as sort_key
     FROM penilaian p
     JOIN users u ON p.id_user = u.id_user
     GROUP BY p.id_user
     ORDER BY sort_key DESC LIMIT 5)
    ORDER BY sort_key DESC
    LIMIT 4
";

$result_activities = $conn->query($query_recent_activities);
$recent_activities = [];
$activity_ids = []; // Untuk mencegah duplikasi user pada penilaian

if ($result_activities) {
    while ($activity = $result_activities->fetch_assoc()) {
        $action = '';
        $icon = '';
        $color = '';
        $time = 'ID: ' . $activity['sort_key']; // Tampilkan ID sebagai pengganti waktu

        switch ($activity['type']) {
            case 'user_baru':
                $action = "User baru registrasi: <strong>" . htmlspecialchars($activity['detail']) . "</strong>";
                $icon = 'ti ti-user-plus';
                $color = 'warning';
                break;
            case 'kriteria_baru':
                $action = "Kriteria baru ditambahkan: <strong>" . htmlspecialchars($activity['detail']) . "</strong>";
                $icon = 'ti ti-article';
                $color = 'primary';
                break;
            case 'alternatif_baru':
                $action = "Prodi baru ditambahkan: <strong>" . htmlspecialchars($activity['detail']) . "</strong>";
                $icon = 'ti ti-building';
                $color = 'success';
                break;
            case 'penilaian_selesai':
                // Cek agar user yang sama tidak muncul berulang kali jika ada di tabel lain
                if (in_array($activity['id'], $activity_ids)) continue 2; // Lanjut ke iterasi berikutnya
                
                $action = "Siswa menyelesaikan penilaian: <strong>" . htmlspecialchars($activity['detail']) . "</strong>";
                $icon = 'ti ti-check';
                $color = 'info';
                $activity_ids[] = $activity['id'];
                break;
        }

        $recent_activities[] = [
            'action' => $action,
            'time' => $time, // Karena tidak ada timestamp, kita tampilkan ID sebagai referensi
            'icon' => $icon,
            'color' => $color
        ];
    }
}

// Jika setelah semua proses array masih kosong, tambahkan pesan default.
if (empty($recent_activities)) {
    $recent_activities[] = [
        'action' => 'Belum ada aktivitas terbaru yang tercatat.',
        'time'   => '',
        'icon'   => 'ti ti-info-circle',
        'color'  => 'secondary'
    ];
}


// Tutup koneksi jika skrip ini adalah akhir dari eksekusi
// $conn->close();

?>