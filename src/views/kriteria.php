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
  <title>Data Kriteria</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/smk3.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <!-- Sidebar navigation-->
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
          <h1 class="mb-4">Data Kriteria</h1>
          <p class="fs-6 mb-4">Berisi aspek-aspek penilaian yang menjadi dasar untuk merekomendasikan program
            studi.
          </p>
          <button type="button" class="btn btn-primary m-1 mt-3" id="tambah">Tambah Kriteria</button>

          <div class="py-6 text-center">
            <table id="myTableKriteria" class="display" style="width:100%">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Kode Kriteria</th>
                  <th>Nama Kriteria</th>
                  <th>Jenis (Benefit/Cost)</th>
                  <th>Bobot (%)</th>
                  <th>Aksi (Ubah/Hapus)</th>
                </tr>
              </thead>
              <tbody>
                <!-- Data will be populated by DataTables -->
              </tbody>
            </table>
          </div>

          <!-- Modal for adding/editing kriteria -->
          <div class="modal fade" id="kriteriaModal" tabindex="-1" aria-labelledby="kriteriaModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalTitle">Tambah Kriteria</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form id="kriteriaForm">
                    <input type="hidden" id="id_kriteria" name="id_kriteria">
                    <input type="hidden" id="formAction" name="formAction" value="add">

                    <div class="mb-3">
                      <label for="kode_kriteria" class="form-label">Kode Kriteria</label>
                      <input type="text" class="form-control" id="kode_kriteria" name="kode_kriteria"
                        placeholder="contoh: K1, C01" required>
                    </div>

                    <div class="mb-3">
                      <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                      <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" required>
                    </div>

                    <div class="mb-3">
                      <label for="jenis" class="form-label">Tipe</label>
                      <select class="form-select" id="jenis" name="jenis" required>
                        <option value="">Pilih Tipe</option>
                        <option value="Benefit">Benefit</option>
                        <option value="Cost">Cost</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="bobot" class="form-label">Bobot</label>
                      <input type="text" class="form-control" id="bobot" name="bobot" required
                        pattern="[0-9]+([.][0-9]{1,2})?" placeholder="contoh: 30, 40, 45.5">
                      <small class="text-muted">Gunakan titik (.) untuk desimal (contoh: 25.5)</small>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- Row 1 End -->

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

  <!-- DataTables -->
  <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Custom Element -->
  <script type="module" src="../components/index-component.js" defer></script>

  <!-- Paling terakhir: JS buatan sendiri -->
  <script src="../scripts/kriteria.js"></script>

  <!-- Sidebar Space -->
  <script src="../components/sidebar-space.js"></script>

</body>

</html>