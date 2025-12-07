<?php
// File: components/sidebar.php
require_once '../auth-session.php'; // Include auth-session for access control
?>
<aside class="left-sidebar">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between pt-3">
            <a href="../views/index.php" class="text-nowrap logo-img d-flex align-items-center gap-2">
                <img src="../assets/images/smk3.png" width="50" alt="" />
                <div>
                    <span class="d-block fs-4 fw-bold">SMK Muhammadiyah 3</span>
                    <span class="d-block fs-4 fw-bold">Tangerang Selatan</span>
                </div>
            </a>
            <!-- <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer ms-2" id="sidebarCollapse">
                <i class="ti ti-menu-2 fs-8"></i>
            </div> -->
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/index.php" aria-expanded="false">
                        <span><i class="ti ti-home-2"></i></span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Input Data</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/kriteria.php" aria-expanded="false">
                        <span><i class="ti ti-list-check"></i></span>
                        <span class="hide-menu">Data Kriteria</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/subkriteria.php" aria-expanded="false">
                        <span><i class="ti ti-list-details"></i></span>
                        <span class="hide-menu">Data Sub Kriteria</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/alternatif.php" aria-expanded="false">
                        <span><i class="ti ti-clipboard-list"></i></span>
                        <span class="hide-menu">Data Alternatif</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/pertanyaan.php" aria-expanded="false">
                        <span><i class="ti ti-help"></i></span>
                        <span class="hide-menu">Data Pertanyaan</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/penilaian.php" aria-expanded="false">
                        <span><i class="ti ti-star"></i></span>
                        <span class="hide-menu">Data Penilaian</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/penilaian_siswa.php" aria-expanded="false">
                        <span><i class="ti ti-star"></i></span>
                        <span class="hide-menu">Data Penilaian Siswa</span>
                    </a>
                </li>
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Perhitungan</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/perhitungan.php" aria-expanded="false">
                        <span><i class="ti ti-calculator"></i></span>
                        <span class="hide-menu">Data Perhitungan</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/perhitungan_siswa.php" aria-expanded="false">
                        <span><i class="ti ti-calculator"></i></span>
                        <span class="hide-menu">Data Perhitungan Siswa</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/perangkingan.php" aria-expanded="false">
                        <span><i class="ti ti-trophy"></i></span>
                        <span class="hide-menu">Data Perangkingan</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/perangkingan_siswa.php" aria-expanded="false">
                        <span><i class="ti ti-trophy"></i></span>
                        <span class="hide-menu">Data Perangkingan Siswa</span>
                    </a>
                </li>
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Manajemen User</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/user.php" aria-expanded="false">
                        <span><i class="ti ti-users"></i></span>
                        <span class="hide-menu">Data User</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../views/profile.php" aria-expanded="false">
                        <span><i class="ti ti-user"></i></span>
                        <span class="hide-menu">Data Profile</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>