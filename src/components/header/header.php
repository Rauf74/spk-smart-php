<?php
// File: components/header.php
require_once '../auth-session.php'; // Include auth-session for access control

// Tentukan path gambar profil berdasarkan jenis kelamin
$profile_image = '../assets/images/profile/user-1.jpg'; // Default placeholder
if (isset($_SESSION['jenis_kelamin'])) {
    if ($_SESSION['jenis_kelamin'] === 'Laki-laki') {
        $profile_image = '../assets/images/profile/user-male.png';
    } elseif ($_SESSION['jenis_kelamin'] === 'Perempuan') {
        $profile_image = '../assets/images/profile/user-female.png';
    }
}
?>
<style>
.sidebar-overlay {
    display: none; /* Sembunyi secara default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: transparent;
    z-index: 10; /* Pastikan di atas konten, tapi di bawah sidebar */
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sidebar-overlay.active {
    display: block; /* Tampilkan saat aktif */
    opacity: 1;
}

/* Pastikan sidebar punya z-index lebih tinggi dari overlay */
.left-sidebar {
    z-index: 11;
}
</style>

<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                    <i class="ti ti-bell-ringing"></i>
                    <div class="notification bg-primary rounded-circle"></div>
                </a>
            </li> -->
        </ul>
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?php echo $profile_image; ?>" alt="" width="35" height="35" class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                        <div class="message-body text-center">
                            <p class="mb-1 fw-bold">Halo,</p>
                            <p class="mb-2"><?php echo isset($_SESSION['nama_user']) ? htmlspecialchars($_SESSION['nama_user']) : 'Guest'; ?></p>
                            <a href="../views/logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>