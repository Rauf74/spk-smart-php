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
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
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
        <!-- Row 1: Header Section -->
        <div class="row mb-4">
          <div class="col-12">
            <h1 class="mb-3 text-primary">Data Kriteria</h1>
            <p class="fs-6 mb-4">Kriteria adalah faktor atau aspek yang dijadikan tolok ukur dalam
              mengevaluasi dan membandingkan alternatif, mencerminkan apa yang benar–benar penting bagi pengambilan
              keputusan.
            </p>
          </div>
        </div>

        <!-- Row 2: Model Card and Infografis -->
        <div class="row mb-4">
          <!-- Model Card -->
          <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Informasi Kriteria</h5>
              </div>
              <div class="card-body">
                <p class="card-text">Total Bobot Kriteria Saat Ini:</p>
                <h3 id="totalBobot" class="text-success mb-3">0%</h3>
                <div class="progress" style="height: 20px;">
                  <div id="bobotProgress" class="progress-bar bg-success" role="progressbar" style="width: 0%;"
                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="text-muted mt-2 small">Pastikan total bobot selalu 100% untuk hasil yang akurat.</p>
              </div>
            </div>
          </div>
          <!-- Infografis -->
          <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">Statistik Kriteria</h5>
              </div>
              <div class="card-body">
                <div class="d-flex justify-content-around align-items-center flex-wrap">
                  <div class="text-center mb-3">
                    <h6 class="text-muted">Jumlah Kriteria</h6>
                    <span id="jumlahKriteria" class="badge bg-primary fs-5">0</span>
                  </div>
                  <div class="text-center mb-3">
                    <h6 class="text-muted">Kriteria Benefit</h6>
                    <span id="jumlahBenefit" class="badge bg-success fs-5">0</span>
                  </div>
                  <div class="text-center mb-3">
                    <h6 class="text-muted">Kriteria Cost</h6>
                    <span id="jumlahCost" class="badge bg-danger fs-5">0</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Row 3: DataTables Section -->
        <div class="row">
          <div class="col-12">
            <div class="card shadow-sm border-0">
              <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Tabel Kriteria</h5>
                <button type="button" class="btn btn-primary" id="tambah">Tambah Kriteria</button>
              </div>
              <div class="card-body">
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
            </div>
          </div>
        </div>

        <!-- Modal for adding/editing kriteria -->
        <div class="modal fade" id="kriteriaModal" tabindex="-1" aria-labelledby="kriteriaModalLabel"
          aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Tambah Kriteria</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                  aria-label="Close"></button>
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

        <!-- Footer -->
        <div class="py-6 px-6 text-center">
          <p class="mb-0 fs-4 text-muted">Design and Developed by RAUF</p>
        </div>
      </div>
    </div>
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
</body>

</html>