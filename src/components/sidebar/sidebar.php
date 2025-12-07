<?php
  // File: components/sidebar.php
  require_once '../auth-session.php'; // Include auth-session for access control

  $role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
  $sidebarMenuFile = 'sidebar-common.php'; // File default untuk menu umum
  if ($role === 'Guru BK') {
      $sidebarMenuFile = 'sidebar-guru-bk.php';
  } elseif ($role === 'Siswa') {
      $sidebarMenuFile = 'sidebar-siswa.php';
  }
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
              <!-- <div class="d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarToggler">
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
                  <li class="sidebar-item">
                      <a class="sidebar-link" href="../views/profile.php" aria-expanded="false">
                          <span><i class="ti ti-user"></i></span>
                          <span class="hide-menu">Data Profile</span>
                      </a>
                  </li>
                  <?php include $sidebarMenuFile; ?>
              </ul>
          </nav>
      </div>
  </aside>