<!-- views/penilaian.php -->
<?php
require_once '../components/auth-session.php';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Penilaian - Guru BK</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/smk3.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <!-- <link rel="stylesheet" href="../assets/css/layout.css"> -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar -->
    <spk-sidebar></spk-sidebar>
    <!-- Main wrapper -->
    <div class="body-wrapper">
      <!-- Header -->
      <spk-header></spk-header>
      <div class="container-fluid">
        <div class="container-fluid">
          <h1 class="mb-4">Data Penilaian - Guru BK</h1>
          <p class="fs-6 mb-4">Menampilkan rekapitulasi jawaban kuesioner dari setiap siswa, lengkap dengan ringkasan
            nilai per kriteria.
          </p>
          <div class="row mb-4">
            <div class="col-md-4">
              <label for="siswaDropdown" class="form-label">Pilih Siswa:</label>
              <select id="siswaDropdown" class="form-select">
                <option value="">Pilih Siswa</option>
                <!-- Daftar siswa akan dimuat via JavaScript -->
              </select>
            </div>
          </div>
          <div id="kuesionerContainer">
            <!-- Kuesioner akan dirender via JavaScript -->
          </div>
        </div>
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
  <script src="../scripts/penilaian.js"></script>
  <!-- Sidebar Space -->
  <script src="../components/sidebar-space.js"></script>
</body>

</html>