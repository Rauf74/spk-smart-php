<?php
require_once __DIR__ . '/../components/auth-session.php';
require_once __DIR__ . '/../server/functions/profile.php';
require_once __DIR__ . '/../server/config/db.php';

// Ambil data pengguna dari sesi yang diperbarui
$user_data = getCurrentUser();

// Pastikan koneksi database tersedia
if (!isset($conn)) {
    die("Koneksi database gagal. Periksa konfigurasi db.php.");
}

// Tentukan path gambar profil berdasarkan jenis kelamin
$profile_image = '../assets/images/profile/user-1.jpg'; // Default placeholder
if (isset($user_data['jenis_kelamin'])) {
    if ($user_data['jenis_kelamin'] === 'Laki-laki') {
        $profile_image = '../assets/images/profile/user-male.png';
    } elseif ($user_data['jenis_kelamin'] === 'Perempuan') {
        $profile_image = '../assets/images/profile/user-female.png';
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Profile - SPK SMART</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/smk3.png" />
    <link rel="stylesheet" href="../assets/css/styles.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Tambahkan Tabler Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/iconfont/tabler-icons.min.css">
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
                <!-- Breadcrumb -->
                <div class="card bg-light-info shadow-none position-relative overflow-hidden">
                    <div class="card-body px-4 py-3">
                        <div class="row align-items-center">
                            <div class="col-9">
                                <h4 class="fw-semibold mb-8">Data Profile</h4>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a class="text-muted"
                                                href="./index.php">Dashboard</a></li>
                                        <li class="breadcrumb-item" aria-current="page">Data Profile</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="col-3">
                                <div class="text-center mb-n5">
                                    <img src="../assets/images/backgrounds/rocket.png" alt="" class="img-fluid mb-n4">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="row">
                    <!-- Profile Info Card -->
                    <div class="col-lg-4">
                        <div class="card" data-user-id="<?php echo htmlspecialchars($user_data['id_user'] ?? ''); ?>">
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="mb-3">
                                        <div class="d-inline-block position-relative">
                                            <img src="<?php echo $profile_image; ?>" alt="Profile"
                                                class="rounded-circle" width="120" height="120">
                                            <div class="position-absolute bottom-0 end-0 bg-success rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 30px; height: 30px;">
                                                <i class="ti ti-check text-white fs-4"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="fw-semibold mb-0" id="nama_lengkap">
                                        <?php echo htmlspecialchars($user_data['nama_user'] ?? ''); ?>
                                    </h5>
                                    <p class="text-muted" id="username_display">
                                        @<?php echo htmlspecialchars($user_data['username'] ?? ''); ?></p>

                                    <div class="d-flex justify-content-center gap-2 mt-3">
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editProfileModal">
                                            <i class="ti ti-edit me-1"></i>Edit Profile
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#changePasswordModal">
                                            <i class="ti ti-lock me-1"></i>Ubah Password
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title fw-semibold mb-4">Tautan Cepat</h5>
                                <div class="d-flex flex-column gap-3">
                                    <a href="./index.php"
                                        class="d-flex align-items-center text-decoration-none text-muted">
                                        <div
                                            class="me-3 round-40 bg-light-primary rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="ti ti-home-2 text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold text-dark">Dashboard</h6>
                                            <p class="mb-0 text-muted fs-3">Kembali ke halaman utama</p>
                                        </div>
                                    </a>
                                    <?php if (isset($user_data['role']) && $user_data['role'] === 'Guru BK'): ?>
                                        <a href="./penilaian.php"
                                            class="d-flex align-items-center text-decoration-none text-muted">
                                            <div
                                                class="me-3 round-40 bg-light-info rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="ti ti-star text-info"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Data Penilaian</h6>
                                                <p class="mb-0 text-muted fs-3">Lihat atau tambah penilaian</p>
                                            </div>
                                        </a>
                                        <a href="./perangkingan.php"
                                            class="d-flex align-items-center text-decoration-none text-muted">
                                            <div
                                                class="me-3 round-40 bg-light-success rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="ti ti-trophy text-success"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Data Perangkingan</h6>
                                                <p class="mb-0 text-muted fs-3">Lihat hasil perangkingan</p>
                                            </div>
                                        </a>
                                    <?php elseif (isset($user_data['role']) && $user_data['role'] === 'Siswa'): ?>
                                        <a href="./penilaian_siswa.php"
                                            class="d-flex align-items-center text-decoration-none text-muted">
                                            <div
                                                class="me-3 round-40 bg-light-info rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="ti ti-star text-info"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Data Penilaian</h6>
                                                <p class="mb-0 text-muted fs-3">Lihat penilaian Anda</p>
                                            </div>
                                        </a>
                                        <a href="./perangkingan_siswa.php"
                                            class="d-flex align-items-center text-decoration-none text-muted">
                                            <div
                                                class="me-3 round-40 bg-light-success rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="ti ti-trophy text-success"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Data Perangkingan</h6>
                                                <p class="mb-0 text-muted fs-3">Lihat peringkat Anda</p>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Details -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h5 class="card-title fw-semibold mb-0">Informasi Profile</h5>
                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editProfileModal">
                                        <i class="ti ti-edit me-1"></i>Edit
                                    </button>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="border rounded-2 p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="ti ti-user text-primary me-2"></i>
                                                <small class="text-muted">Nama Lengkap</small>
                                            </div>
                                            <h6 class="mb-0" id="nama_lengkap">
                                                <?php echo htmlspecialchars($user_data['nama_user'] ?? ''); ?></h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="border rounded-2 p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="ti ti-at text-info me-2"></i>
                                                <small class="text-muted">Username</small>
                                            </div>
                                            <h6 class="mb-0" id="username_display">
                                                @<?php echo htmlspecialchars($user_data['username'] ?? ''); ?></h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="border rounded-2 p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="ti ti-id text-success me-2"></i>
                                                <small class="text-muted">User ID</small>
                                            </div>
                                            <h6 class="mb-0" id="user_id_display">
                                                #<?php echo str_pad($user_data['id_user'] ?? '', 4, '0', STR_PAD_LEFT); ?>
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="border rounded-2 p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="ti ti-shield-check text-warning me-2"></i>
                                                <small class="text-muted">Status Akun</small>
                                            </div>
                                            <span class="badge rounded-3 fw-semibold" id="status_akun"><?php
                                            echo ($user_data['is_logged_in'] ?? 0) == 1 ? '<span class="badge bg-success rounded-3 fw-semibold">Online</span>' : '<span class="badge bg-secondary rounded-3 fw-semibold">Offline</span>';
                                            ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="border rounded-2 p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <!-- Ganti ke ikon Font Awesome sebagai alternatif -->
                                                <i class="fas fa-venus-mars text-primary me-2"></i>
                                                <small class="text-muted">Jenis Kelamin</small>
                                            </div>
                                            <h6 class="mb-0" id="jenis_kelamin_display">
                                                <?php echo htmlspecialchars($user_data['jenis_kelamin'] ?? '-'); ?>
                                            </h6>
                                        </div>
                                    </div>
                                    <?php if (isset($user_data['role']) && $user_data['role'] === 'Siswa' && isset($user_data['nis']) && $user_data['nis']): ?>
                                        <div class="col-md-6 mb-4">
                                            <div class="border rounded-2 p-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="ti ti-id-badge text-info me-2"></i>
                                                    <small class="text-muted">NIS</small>
                                                </div>
                                                <h6 class="mb-0" id="nis_display">
                                                    <?php echo htmlspecialchars($user_data['nis']); ?></h6>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Security Section -->
                                <div class="mt-4">
                                    <h6 class="fw-semibold mb-3">Keamanan Akun</h6>
                                    <div class="d-flex align-items-center justify-content-between p-3 border rounded-2">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-lock text-danger me-3"></i>
                                            <div>
                                                <h6 class="mb-0">Password</h6>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#changePasswordModal">
                                            Ubah Password
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-overlay"></div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editProfileForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_user" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="edit_nama_user" name="nama_user"
                                value="<?php echo htmlspecialchars($user_data['nama_user'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="edit_username" name="username"
                                value="<?php echo htmlspecialchars($user_data['username'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select class="form-control" id="edit_jenis_kelamin" name="jenis_kelamin">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" <?php echo ($user_data['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo ($user_data['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                        <input type="hidden" name="action" value="update_profile">
                        <input type="hidden" name="ajax" value="1">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">Ubah Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="changePasswordForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="current_password" name="current_password"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <div class="form-text">Password minimal 6 karakter</div>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                required>
                        </div>
                        <input type="hidden" name="action" value="change_password">
                        <input type="hidden" name="ajax" value="1">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../components/sidebarmenu.js"></script>
    <script src="../components/app.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <!-- Custom Element -->
    <script type="module" src="../components/index-component.js" defer></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <!-- Script Profile -->
    <script src="../scripts/profile.js"></script>
    <!-- Sidebar Space -->
    <script src="../components/sidebar-space.js"></script>
</body>

</html>