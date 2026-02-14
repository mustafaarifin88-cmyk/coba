<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/compiled/css/table-datatable-jquery.css') ?>">

<style>
    .card-modern {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        background: #fff;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 25px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .card-header-modern::after {
        content: '';
        position: absolute;
        right: -20px;
        top: -20px;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .student-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #eef2f7;
        background: #f8f9fa;
    }

    .stat-badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
        min-width: 40px;
        display: inline-block;
        text-align: center;
    }

    .bg-soft-success { background: #d1e7dd; color: #0f5132; }
    .bg-soft-info { background: #cff4fc; color: #055160; }
    .bg-soft-warning { background: #fff3cd; color: #664d03; }
    .bg-soft-danger { background: #f8d7da; color: #842029; }

    .progress-thin {
        height: 6px;
        border-radius: 10px;
        background-color: #e9ecef;
        margin-top: 8px;
    }

    .table-modern thead th {
        background-color: #f8f9fa;
        color: #607080;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        border-bottom: 2px solid #eef2f7;
        padding: 15px;
    }

    .table-modern tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f4f8;
    }
    
    .btn-back {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 10px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s;
        backdrop-filter: blur(5px);
        text-decoration: none;
        z-index: 2;
    }

    .btn-back:hover {
        background: white;
        color: #435ebe;
        transform: translateX(-3px);
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Detail Kelas</h3>
            <p class="text-muted mb-0">Statistik kehadiran siswa di kelas ini.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/kelas') ?>">Kelas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card card-modern">
        <div class="card-header card-header-modern">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 p-3 rounded-circle text-white">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <h5 class="mb-0 text-white fw-bold"><?= $kelas['nama_kelas'] ?></h5>
                    <p class="mb-0 text-white-50 small"><?= $kelas['jurusan'] ?></p>
                </div>
            </div>
            <a href="<?= base_url('guru/kelas') ?>" class="btn-back">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-modern table-hover" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="35%">Data Siswa</th>
                            <th class="text-center" width="10%">Hadir</th>
                            <th class="text-center" width="10%">Sakit</th>
                            <th class="text-center" width="10%">Izin</th>
                            <th class="text-center" width="10%">Alfa</th>
                            <th class="text-center" width="20%">Persentase Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($siswa_data as $row) : ?>
                            <?php
                                $total = $row['hadir'] + $row['sakit'] + $row['izin'] + $row['alfa'];
                                $persen = ($total > 0) ? round(($row['hadir'] / $total) * 100) : 0;
                                
                                $progressColor = 'bg-success';
                                if($persen < 50) $progressColor = 'bg-danger';
                                elseif($persen < 75) $progressColor = 'bg-warning';
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= base_url('uploads/foto_siswa/' . ($row['siswa']['foto'] ?: 'default.jpg')) ?>" 
                                             class="student-avatar me-3 shadow-sm" 
                                             onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                                        <div>
                                            <h6 class="mb-0 text-dark fw-bold"><?= $row['siswa']['nama_lengkap'] ?></h6>
                                            <small class="text-muted d-flex align-items-center gap-1">
                                                <i class="bi bi-upc-scan"></i> <?= $row['siswa']['nisn'] ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="stat-badge bg-soft-success"><?= $row['hadir'] ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="stat-badge bg-soft-info"><?= $row['sakit'] ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="stat-badge bg-soft-warning"><?= $row['izin'] ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="stat-badge bg-soft-danger"><?= $row['alfa'] ?></span>
                                </td>
                                <td class="px-4">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-bold text-dark small"><?= $persen ?>%</span>
                                        <span class="text-muted small">Kehadiran</span>
                                    </div>
                                    <div class="progress progress-thin">
                                        <div class="progress-bar <?= $progressColor ?>" role="progressbar" style="width: <?= $persen ?>%" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>
<?= $this->endSection() ?>