<!-- Cek Sesi Login -->
<?php
require_once '../components/auth-session.php';
?>
<!-- End Cek Sesi Login -->

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penilaian - Siswa</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/smk3.png" />
    <link rel="stylesheet" href="../assets/css/styles.min.css" />
    <!-- <link rel="stylesheet" href="../assets/css/layout.css"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <spk-sidebar></spk-sidebar>
        <!-- Sidebar End -->
        <!-- Main wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <spk-header></spk-header>
            <!-- Header End -->
            <div class="container-fluid">
                <!-- Row 1 -->
                <div class="container-fluid">
                    <h1 class="mb-4">Data Penilaian Saya</h1>
                    <p class="fs-6 mb-4">Halaman bagi Anda untuk mengisi kuesioner penjurusan sesuai dengan minat dan
                        preferensi pribadi.
                    </p>
                    <p class="form-label">Selamat datang,
                        <strong><?php echo htmlspecialchars($_SESSION['nama_user'] ?? 'Pengguna'); ?></strong> (NIS:
                        <?php echo htmlspecialchars($_SESSION['nis'] ?? 'N/A'); ?>)
                    </p>
                    <div id="kuesionerContainer">
                        <!-- Kuesioner akan dimuat via JavaScript -->
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="py-6 px-6 text-center">
                    <p class="mb-0 fs-4">Design and Developed by RAUF</p>
                </div>
            </div>
        </div>
        <div class="sidebar-overlay"></div>
    </div>

    <!-- Core JS Files -->
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../components/sidebarmenu.js"></script>
    <script src="../components/app.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <!-- Custom Element -->
    <script type="module" src="../components/index-component.js" defer></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Script Penilaian -->
    <script src="../scripts/penilaian_siswa.js"></script>
    <script>
        window.id_user = <?php echo json_encode($_SESSION['user_id'] ?? null); ?>;
    </script>
    <!-- Sidebar Space -->
    <script src="../components/sidebar-space.js"></script>
</body>

</html>