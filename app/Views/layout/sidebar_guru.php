<?php
use App\Models\SekolahModel;
helper('theme');
$theme = get_theme_setting();

$sidebarBg = ($theme['sidebar_bg_type'] == 'image') 
    ? "url('".base_url('uploads/theme/'.$theme['sidebar_bg_value'])."')" 
    : $theme['sidebar_bg_value'];

$uri = service('uri');
$segment = $uri->getTotalSegments() > 0 ? $uri->getSegment(1) : ''; 
$subsegment = $uri->getTotalSegments() > 1 ? $uri->getSegment(2) : ''; 

$namaUser = session()->get('nama');
$foto = session()->get('foto') ? session()->get('foto') : 'default.jpg';

$sekolahModel = new SekolahModel();
$sekolah = $sekolahModel->first();
$logoUrl = ($sekolah && !empty($sekolah['logo'])) 
    ? base_url('uploads/logo/' . $sekolah['logo']) 
    : base_url('assets/compiled/png/logo_sekolah.png');
$namaSekolah = $sekolah['nama_sekolah'] ?? 'SMKN 1 KRAS';
?>

<style>
    .sidebar-wrapper {
        background: <?= $sidebarBg ?> !important;
        background-size: cover !important;
        background-position: center !important;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        border-radius: 0 20px 20px 0;
        transition: all 0.3s;
    }
    
    .sidebar-backdrop {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        height: 100%;
        width: 100%;
        position: absolute;
        top: 0; left: 0; z-index: -1;
        border-radius: 0 20px 20px 0;
    }

    .sidebar-header {
        padding: 2rem 1rem 1rem;
        text-align: center;
    }

    .school-logo-sidebar {
        width: 50px;
        height: 50px;
        object-fit: contain;
    }

    .school-name-sidebar {
        font-weight: 800;
        font-size: 1rem;
        color: #25396f;
        line-height: 1.2;
        margin-top: 5px;
        text-transform: uppercase;
    }

    .sidebar-profile {
        text-align: center;
        padding: 15px;
        margin: 0 15px 15px;
        background: rgba(67, 94, 190, 0.05);
        border-radius: 15px;
        border: 1px solid rgba(67, 94, 190, 0.1);
    }

    .sidebar-profile img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        object-fit: cover;
        margin-bottom: 8px;
    }

    .sidebar-link {
        border-radius: 12px !important;
        margin-bottom: 5px;
        font-weight: 600;
        color: #607080;
    }
    
    .sidebar-link:hover {
        background-color: rgba(67, 94, 190, 0.08);
        color: #435ebe;
    }

    .sidebar-item.active .sidebar-link {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        box-shadow: 0 5px 15px rgba(67, 94, 190, 0.3);
        color: #fff !important;
    }
    
    .sidebar-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: #a0aec0;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 20px;
        margin-bottom: 10px;
        padding-left: 15px;
    }
</style>

<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-backdrop"></div>
        
        <div class="sidebar-header position-relative">
            <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                <img src="<?= $logoUrl ?>" alt="Logo" class="school-logo-sidebar">
            </div>
            <div class="school-name-sidebar"><?= $namaSekolah ?></div>
            
            <div class="sidebar-toggler x position-absolute top-0 end-0 mt-2 me-2">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x fs-3 text-dark"></i></a>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="sidebar-profile">
                <img src="<?= base_url('uploads/foto_guru/' . $foto) ?>" alt="Foto Profil" onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                <h6 class="mb-0 text-dark fw-bold text-truncate"><?= esc($namaUser) ?></h6>
                <span class="badge bg-light-primary text-primary mt-1" style="font-size: 0.7rem;">GURU PENGAJAR</span>
            </div>

            <ul class="menu">
                <li class="sidebar-title">Menu Utama</li>

                <li class="sidebar-item <?= ($subsegment == 'dashboard') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/dashboard') ?>" class='sidebar-link'>
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item <?= ($subsegment == 'kelas') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/kelas') ?>" class='sidebar-link'>
                        <i class="bi bi-person-workspace"></i>
                        <span>Kelas Ajar</span>
                    </a>
                </li>

                <li class="sidebar-item <?= ($subsegment == 'presensi') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/presensi') ?>" class='sidebar-link'>
                        <i class="bi bi-qr-code-scan"></i>
                        <span>Scan Presensi</span>
                    </a>
                </li>

                <li class="sidebar-title">Akademik</li>

                <li class="sidebar-item <?= ($subsegment == 'jurnal') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/jurnal') ?>" class='sidebar-link'>
                        <i class="bi bi-journal-text"></i>
                        <span>Jurnal Mengajar</span>
                    </a>
                </li>

                <li class="sidebar-item <?= ($subsegment == 'penilaian') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/penilaian') ?>" class='sidebar-link'>
                        <i class="bi bi-clipboard-data-fill"></i>
                        <span>Penilaian</span>
                    </a>
                </li>

                <li class="sidebar-item <?= ($subsegment == 'perangkat-ajar') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/perangkat-ajar') ?>" class='sidebar-link'>
                        <i class="bi bi-collection-fill"></i>
                        <span>Perangkat Ajar</span>
                    </a>
                </li>

                <li class="sidebar-title">Kesiswaan & Laporan</li>

                <li class="sidebar-item <?= ($subsegment == 'kedisiplinan') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/kedisiplinan') ?>" class='sidebar-link'>
                        <i class="bi bi-shield-exclamation"></i>
                        <span>Pelanggaran Siswa</span>
                    </a>
                </li>

                <li class="sidebar-item <?= ($subsegment == 'laporan') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/laporan') ?>" class='sidebar-link'>
                        <i class="bi bi-printer-fill"></i>
                        <span>Laporan Lengkap</span>
                    </a>
                </li>

                <li class="sidebar-title">Pengaturan</li>

                <li class="sidebar-item <?= ($subsegment == 'profil') ? 'active' : '' ?>">
                    <a href="<?= base_url('guru/profil') ?>" class='sidebar-link'>
                        <i class="bi bi-person-circle"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>

                <li class="sidebar-item mt-4 mb-5">
                    <a href="<?= base_url('auth/logout') ?>" class='sidebar-link text-danger bg-light-danger border-0'>
                        <i class="bi bi-box-arrow-left text-danger"></i>
                        <span class="text-danger fw-bold">Keluar Aplikasi</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('btnToggleSidebar');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                document.getElementById('sidebar').classList.toggle('active');
            });
        }
    });
</script>