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

$role = session()->get('level');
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
            <!-- Profil User -->
            <div class="sidebar-profile">
                <img src="<?= base_url('uploads/foto_profil/' . $foto) ?>" alt="Foto" onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                <div class="fw-bold text-dark text-truncate"><?= esc($namaUser) ?></div>
                <span class="badge bg-light-primary text-primary" style="font-size: 0.7rem;"><?= strtoupper($role) ?></span>
            </div>

            <ul class="menu">
                <li class="sidebar-title">Menu Utama</li>

                <?php if($role == 'admin'): ?>
                    <li class="sidebar-item <?= ($segment == 'admin' && $subsegment == 'dashboard') ? 'active' : '' ?>">
                        <a href="<?= base_url('admin/dashboard') ?>" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-title">Master Data</li>
                    
                    <li class="sidebar-item has-sub <?= in_array($subsegment, ['siswa', 'guru', 'kelas', 'mapel', 'tahun-ajaran', 'sekolah', 'libur-nasional', 'pelanggaran']) ? 'active' : '' ?>">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-database-fill"></i>
                            <span>Data Master</span>
                        </a>
                        <ul class="submenu <?= in_array($subsegment, ['siswa', 'guru', 'kelas', 'mapel', 'tahun-ajaran', 'sekolah', 'libur-nasional', 'pelanggaran']) ? 'active' : '' ?>">
                            <li class="submenu-item <?= ($subsegment == 'sekolah') ? 'active' : '' ?>"><a href="<?= base_url('admin/sekolah') ?>">Identitas Sekolah</a></li>
                            <li class="submenu-item <?= ($subsegment == 'tahun-ajaran') ? 'active' : '' ?>"><a href="<?= base_url('admin/tahun-ajaran') ?>">Tahun Ajaran</a></li>
                            <li class="submenu-item <?= ($subsegment == 'guru') ? 'active' : '' ?>"><a href="<?= base_url('admin/guru') ?>">Data Guru</a></li>
                            <li class="submenu-item <?= ($subsegment == 'siswa') ? 'active' : '' ?>"><a href="<?= base_url('admin/siswa') ?>">Data Siswa</a></li>
                            <li class="submenu-item <?= ($subsegment == 'kelas') ? 'active' : '' ?>"><a href="<?= base_url('admin/kelas') ?>">Data Kelas</a></li>
                            <li class="submenu-item <?= ($subsegment == 'mapel') ? 'active' : '' ?>"><a href="<?= base_url('admin/mapel') ?>">Mata Pelajaran</a></li>
                            <li class="submenu-item <?= ($subsegment == 'pelanggaran') ? 'active' : '' ?>"><a href="<?= base_url('admin/pelanggaran') ?>">Pelanggaran</a></li>
                            <li class="submenu-item <?= ($subsegment == 'libur-nasional') ? 'active' : '' ?>"><a href="<?= base_url('admin/libur-nasional') ?>">Hari Libur</a></li>
                        </ul>
                    </li>

                    <li class="sidebar-item has-sub <?= in_array($subsegment, ['jadwal-pelajaran', 'jadwal']) ? 'active' : '' ?>">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-calendar-week-fill"></i>
                            <span>Penjadwalan</span>
                        </a>
                        <ul class="submenu <?= in_array($subsegment, ['jadwal-pelajaran', 'jadwal']) ? 'active' : '' ?>">
                            <li class="submenu-item <?= ($subsegment == 'jadwal-pelajaran') ? 'active' : '' ?>"><a href="<?= base_url('admin/jadwal-pelajaran') ?>">Jadwal Pelajaran</a></li>
                            <li class="submenu-item <?= ($subsegment == 'jadwal') ? 'active' : '' ?>"><a href="<?= base_url('admin/jadwal') ?>">Jadwal Sholat & Ekskul</a></li>
                        </ul>
                    </li>

                    <li class="sidebar-title">Absensi & Laporan</li>

                    <li class="sidebar-item <?= ($segment == 'scan') ? 'active' : '' ?>">
                        <a href="<?= base_url('scan') ?>" class='sidebar-link'>
                            <i class="bi bi-qr-code-scan"></i>
                            <span>Scan QR Code</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?= ($subsegment == 'koreksi') ? 'active' : '' ?>">
                        <a href="<?= base_url('admin/koreksi') ?>" class='sidebar-link'>
                            <i class="bi bi-pencil-square"></i>
                            <span>Koreksi Harian</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?= ($subsegment == 'koreksi-kegiatan') ? 'active' : '' ?>">
                        <a href="<?= base_url('admin/koreksi-kegiatan') ?>" class='sidebar-link'>
                            <i class="bi bi-calendar-check"></i>
                            <span>Koreksi Kegiatan</span>
                        </a>
                    </li>

                    <li class="sidebar-item has-sub <?= in_array($subsegment, ['laporan', 'laporan-mapel', 'laporan-kegiatan']) ? 'active' : '' ?>">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-printer-fill"></i>
                            <span>Laporan</span>
                        </a>
                        <ul class="submenu <?= in_array($subsegment, ['laporan', 'laporan-mapel', 'laporan-kegiatan']) ? 'active' : '' ?>">
                            <li class="submenu-item <?= ($subsegment == 'laporan') ? 'active' : '' ?>"><a href="<?= base_url('admin/laporan') ?>">Rekap Bulanan</a></li>
                            <li class="submenu-item <?= ($subsegment == 'laporan-mapel') ? 'active' : '' ?>"><a href="<?= base_url('admin/laporan-mapel') ?>">Absensi Mapel</a></li>
                            <li class="submenu-item <?= ($subsegment == 'laporan-kegiatan') ? 'active' : '' ?>"><a href="<?= base_url('admin/laporan-kegiatan') ?>">Sholat & Ekskul</a></li>
                        </ul>
                    </li>

                    <li class="sidebar-title">Pengaturan</li>

                    <li class="sidebar-item has-sub <?= in_array($subsegment, ['users', 'setting-jam', 'setting-gps', 'setting-whatsapp', 'whatsapp', 'setting-print', 'setting-theme', 'cetak-kartu']) ? 'active' : '' ?>">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-gear-fill"></i>
                            <span>Sistem</span>
                        </a>
                        <ul class="submenu <?= in_array($subsegment, ['users', 'setting-jam', 'setting-gps', 'setting-whatsapp', 'whatsapp', 'setting-print', 'setting-theme', 'cetak-kartu']) ? 'active' : '' ?>">
                            <li class="submenu-item <?= ($subsegment == 'users') ? 'active' : '' ?>"><a href="<?= base_url('admin/users') ?>">Manajemen User</a></li>
                            <li class="submenu-item <?= ($subsegment == 'setting-jam') ? 'active' : '' ?>"><a href="<?= base_url('admin/setting-jam') ?>">Jam Kerja</a></li>
                            <li class="submenu-item <?= ($subsegment == 'setting-gps') ? 'active' : '' ?>"><a href="<?= base_url('admin/setting-gps') ?>">Lokasi & Radius</a></li>
                            <li class="submenu-item <?= ($subsegment == 'setting-whatsapp') ? 'active' : '' ?>"><a href="<?= base_url('admin/setting-whatsapp') ?>">Config WhatsApp</a></li>
                            <li class="submenu-item <?= ($subsegment == 'whatsapp') ? 'active' : '' ?>"><a href="<?= base_url('admin/whatsapp') ?>">Scan WA (Server)</a></li>
                            <li class="submenu-item <?= ($subsegment == 'cetak-kartu') ? 'active' : '' ?>"><a href="<?= base_url('admin/cetak-kartu') ?>">Cetak Kartu</a></li>
                            <li class="submenu-item <?= ($subsegment == 'setting-print') ? 'active' : '' ?>"><a href="<?= base_url('admin/setting-print') ?>">Opsi Cetak</a></li>
                            <li class="submenu-item <?= ($subsegment == 'setting-theme') ? 'active' : '' ?>"><a href="<?= base_url('admin/setting-theme') ?>">Tampilan</a></li>
                        </ul>
                    </li>
                    
                    <li class="sidebar-item <?= ($subsegment == 'updater') ? 'active' : '' ?>">
                        <a href="<?= base_url('admin/updater') ?>" class='sidebar-link'>
                            <i class="bi bi-arrow-repeat"></i>
                            <span>Update Sistem</span>
                        </a>
                    </li>

                <?php else: // PETUGAS ?>
                    <li class="sidebar-item <?= ($segment == 'petugas' && $subsegment == 'dashboard') ? 'active' : '' ?>">
                        <a href="<?= base_url('petugas/dashboard') ?>" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?= ($segment == 'scan') ? 'active' : '' ?>">
                        <a href="<?= base_url('scan') ?>" class='sidebar-link'>
                            <i class="bi bi-qr-code-scan"></i>
                            <span>Scan QR Code</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?= ($subsegment == 'data-absensi') ? 'active' : '' ?>">
                        <a href="<?= base_url('petugas/data-absensi') ?>" class='sidebar-link'>
                            <i class="bi bi-table"></i>
                            <span>Data Absensi</span>
                        </a>
                    </li>
                <?php endif; ?>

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
        
        // Handle Submenu Toggle
        const hasSubMenu = document.querySelectorAll('.has-sub');
        hasSubMenu.forEach(item => {
            const link = item.querySelector('.sidebar-link');
            link.addEventListener('click', function(e) {
                e.preventDefault();
                item.classList.toggle('active');
            });
        });
    });
</script>