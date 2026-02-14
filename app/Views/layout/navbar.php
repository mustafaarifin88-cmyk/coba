<?php
    $jam = date('H');
    if ($jam >= 5 && $jam < 11) {
        $sapaan = "Selamat Pagi";
        $iconSapaan = "bi-sun-fill text-warning";
    } elseif ($jam >= 11 && $jam < 15) {
        $sapaan = "Selamat Siang";
        $iconSapaan = "bi-brightness-high-fill text-warning";
    } elseif ($jam >= 15 && $jam < 18) {
        $sapaan = "Selamat Sore";
        $iconSapaan = "bi-sunset-fill text-warning";
    } else {
        $sapaan = "Selamat Malam";
        $iconSapaan = "bi-moon-stars-fill text-primary";
    }
    
    $hariIni = date('d F Y');
    $namaUser = session()->get('nama');
    $level = session()->get('level');
    $foto = session()->get('foto') ? session()->get('foto') : 'default.jpg';

    // PERBAIKAN: Logika Folder Foto Berdasarkan Level
    $fotoFolder = 'uploads/foto_profil/'; // Default Admin/Petugas
    if ($level == 'guru') {
        $fotoFolder = 'uploads/foto_guru/';
    } elseif ($level == 'siswa') {
        $fotoFolder = 'uploads/foto_siswa/';
    }
    
    // Gabungkan path
    $fotoUrl = base_url($fotoFolder . $foto);
?>

<style>
    .navbar-glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .navbar-glass:hover {
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    }
    
    .nav-time {
        font-weight: 700;
        color: #435ebe;
        background: rgba(67, 94, 190, 0.1);
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.9rem;
    }

    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<header class='mb-3'>
    <nav class="navbar navbar-expand navbar-light navbar-top navbar-glass">
        <div class="container-fluid">
            <a href="#" class="burger-btn d-block" id="btnToggleSidebar">
                <i class="bi bi-justify fs-3"></i>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown me-3">
                        <div class="d-flex align-items-center mt-2">
                            <span class="nav-time d-none d-lg-block me-3">
                                <i class="<?= $iconSapaan ?> me-1"></i> <?= $sapaan ?>
                            </span>
                            <span class="text-muted small d-none d-md-block"><?= $hariIni ?></span>
                        </div>
                    </li>
                </ul>
                
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-menu d-flex">
                            <div class="user-name text-end me-3">
                                <h6 class="mb-0 text-gray-600 text-truncate" style="max-width: 150px;"><?= $namaUser ?></h6>
                                <p class="mb-0 text-sm text-gray-600 text-uppercase"><?= $level ?></p>
                            </div>
                            <div class="user-img d-flex align-items-center">
                                <div class="avatar avatar-md border border-2 border-light shadow-sm">
                                    <!-- PERBAIKAN: Menggunakan URL Foto Dinamis -->
                                    <img src="<?= $fotoUrl ?>" alt="Face" onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                                </div>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 custom-dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <li>
                            <h6 class="dropdown-header text-gray-400 text-uppercase fs-7 ls-1">Account</h6>
                        </li>
                        
                        <?php if($level == 'admin'): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="<?= base_url('admin/profil') ?>">
                                <i class="bi bi-person-circle me-3 text-primary"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="<?= base_url('admin/setting-gps') ?>">
                                <i class="bi bi-geo-alt-fill me-3 text-warning"></i> Lokasi Kantor
                            </a>
                        </li>
                        <?php elseif($level == 'guru'): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="<?= base_url('guru/profil') ?>">
                                <i class="bi bi-person-circle me-3 text-primary"></i> Profil Saya
                            </a>
                        </li>
                        <?php elseif($level == 'siswa'): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="<?= base_url('siswa/profil') ?>">
                                <i class="bi bi-person-circle me-3 text-primary"></i> Profil Saya
                            </a>
                        </li>
                        <?php endif; ?>

                        <li><hr class="dropdown-divider border-light"></li>
                        
                        <li>
                            <a class="dropdown-item d-flex align-items-center text-danger" href="<?= base_url('auth/logout') ?>">
                                <i class="bi bi-box-arrow-right me-3"></i> Log Out
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>