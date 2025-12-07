<?php
// Prevent multiple inclusions of this file
if (defined('AUTH_SESSION_INCLUDED')) {
    return;
}
define('AUTH_SESSION_INCLUDED', true);

// Mulai sesi hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
// require_once '../server/config/db.php';

// Fungsi untuk memeriksa apakah pengguna sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Define role-based access rules for each page
$accessRules = [
    'index.php' => ['Guru BK', 'Siswa'], // Both roles can access
    'kriteria.php' => ['Guru BK'],       // Only Guru BK
    'subkriteria.php' => ['Guru BK'],    // Only Guru BK
    'alternatif.php' => ['Guru BK'],     // Only Guru BK
    'pertanyaan.php' => ['Guru BK'],     // Only Guru BK
    'penilaian.php' => ['Guru BK'],      // Both roles
    'penilaian_siswa.php' => ['Siswa'],  // Only Siswa
    'perhitungan.php' => ['Guru BK'],    // Only Guru BK
    'perhitungan_siswa.php' => ['Siswa'], // Only Siswa
    'perangkingan.php' => ['Guru BK'],   // Only Guru BK
    'perangkingan_siswa.php' => ['Siswa'], // Only Siswa
    'user.php' => ['Guru BK'],           // Only Guru BK
    'profile.php' => ['Guru BK', 'Siswa'], // Both roles
    'login.php' => [],                   // No role check (public, but redirects if logged in)
    'logout.php' => ['Guru BK', 'Siswa'], // Both roles (requires login)
    'register.php' => []                 // Public, if exists
];

// Fungsi untuk memeriksa akses berdasarkan halaman dan peran
function checkPageAccess() {
    global $accessRules;

    // Get the current page filename
    $currentPage = basename($_SERVER['PHP_SELF']);

    // Special case for login.php and register.php: redirect if already logged in
    if (in_array($currentPage, ['login.php', 'register.php'])) {
        if (isLoggedIn()) {
            header('Location: ../views/index.php');
            exit();
        }
        return; // No further checks needed
    }

    // Check if user is logged in
    if (!isLoggedIn()) {
        header('Location: ../views/login.php');
        exit();
    }

    // Check if the current page has defined access rules
    if (isset($accessRules[$currentPage]) && !empty($accessRules[$currentPage])) {
        $userRole = $_SESSION['role'] ?? null;
        if (!in_array($userRole, $accessRules[$currentPage])) {
            header('Location: ../views/index.php');
            exit();
        }
    }
    // If page not in $accessRules, allow access (default to open, adjust as needed)
}

// Automatically check access when this file is included
checkPageAccess();
?>