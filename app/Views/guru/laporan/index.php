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
    }

    .form-label-custom {
        font-weight: 700;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control-modern, .form-select-modern {
        border: 2px solid #eef2f7;
        border-radius: 12px;
        padding: 10px 15px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control-modern:focus, .form-select-modern:focus {
        border-color: #435ebe;
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
    }

    .btn-filter {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(67, 94, 190, 0.2);
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 94, 190, 0.3);
        background: linear-gradient(135deg, #304aca 0%, #1a2a5e 100%);
        color: white;
    }

    .btn-quick-range {
        border: 1px solid #eef2f7;
        background: #fff;
        color: #607080;
        border-radius: 50px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s;
        margin-right: 5px;
        margin-bottom: 5px;
        display: inline-block;
        cursor: pointer;
    }

    .btn-quick-range:hover, .btn-quick-range.active {
        background: #e0e7ff;
        color: #435ebe;
        border-color: #435ebe;
    }

    .table-modern thead th {
        background-color: #f8f9fa;
        color: #607080;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        border-bottom: 2px solid #eef2f7;
        padding: 15px;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f4f8;
        font-size: 0.95rem;
    }

    .table-modern tbody tr:hover {
        background-color: #fcfdff;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-hadir { background: #d1e7dd; color: #0f5132; }
    .status-sakit { background: #cff4fc; color: #055160; }
    .status-izin { background: #fff3cd; color: #664d03; }
    .status-alfa { background: #f8d7da; color: #842029; }
    
    .status-ringan { background: #e8f5e9; color: #2e7d32; }
    .status-sedang { background: #fff8e1; color: #f57f17; }
    .status-berat { background: #ffebee; color: #c62828; }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Laporan Kelas</h3>
            <p class="text-muted mb-0">Lihat rekapitulasi absensi dan kedisiplinan siswa.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card card-modern mb-4">
        <div class="card-header card-header-modern">
            <h5 class="mb-0 text-white"><i class="bi bi-funnel-fill me-2"></i> Filter Laporan</h5>
        </div>
        <div class="card-body p-4">
            <form action="" method="get">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label-custom">Jenis Laporan</label>
                        <select name="jenis" class="form-select form-select-modern" required>
                            <option value="absensi" <?= ($filter['jenis'] == 'absensi') ? 'selected' : '' ?>>Absensi Siswa</option>
                            <option value="kedisiplinan" <?= ($filter['jenis'] == 'kedisiplinan') ? 'selected' : '' ?>>Pelanggaran / Kedisiplinan</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label-custom">Pilih Kelas</label>
                        <select name="kelas_id" class="form-select form-select-modern" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            <?php foreach($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= ($filter['kelas_id'] == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label-custom">Rentang Waktu</label>
                        <div>
                            <label class="btn-quick-range <?= ($filter['range'] == '1_minggu') ? 'active' : '' ?>">
                                <input type="radio" name="range" value="1_minggu" class="d-none" onchange="this.form.submit()" <?= ($filter['range'] == '1_minggu') ? 'checked' : '' ?>> 1 Minggu
                            </label>
                            <label class="btn-quick-range <?= ($filter['range'] == '1_bulan') ? 'active' : '' ?>">
                                <input type="radio" name="range" value="1_bulan" class="d-none" onchange="this.form.submit()" <?= ($filter['range'] == '1_bulan') ? 'checked' : '' ?>> 1 Bulan
                            </label>
                            <label class="btn-quick-range <?= ($filter['range'] == '1_tahun') ? 'active' : '' ?>">
                                <input type="radio" name="range" value="1_tahun" class="d-none" onchange="this.form.submit()" <?= ($filter['range'] == '1_tahun') ? 'checked' : '' ?>> 1 Tahun
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-filter w-100">
                            <i class="bi bi-search me-2"></i> Tampilkan Data
                        </button>
                    </div>
                </div>
                
                <div class="accordion" id="accordionAdvanced">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed bg-light rounded-3 py-2 px-3 text-muted small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="bi bi-calendar-range me-2"></i> Custom Tanggal Manual
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse <?= (!$filter['range'] && $filter['tgl_awal']) ? 'show' : '' ?>" data-bs-parent="#accordionAdvanced">
                            <div class="accordion-body px-0 pt-3 pb-0">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label-custom small">Dari Tanggal</label>
                                        <input type="date" name="tgl_awal" class="form-control form-control-modern" value="<?= $filter['tgl_awal'] ?>">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label-custom small">Sampai Tanggal</label>
                                        <input type="date" name="tgl_akhir" class="form-control form-control-modern" value="<?= $filter['tgl_akhir'] ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if(!empty($laporan)): ?>
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table class="table table-modern table-hover" id="table1">
                        <thead>
                            <?php if($filter['jenis'] == 'absensi'): ?>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Siswa</th>
                                    <th class="text-center">Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Siswa</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th class="text-center">Poin</th>
                                    <th class="text-center">Kategori</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($laporan as $row) : ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $row['nama_lengkap'] ?></div>
                                        <small class="text-muted"><?= $row['nisn'] ?></small>
                                    </td>
                                    
                                    <?php if($filter['jenis'] == 'absensi'): ?>
                                        <td class="text-center">
                                            <?php 
                                                $status = $row['status'];
                                                $bgClass = 'status-hadir';
                                                if($status == 'Sakit') $bgClass = 'status-sakit';
                                                if($status == 'Izin') $bgClass = 'status-izin';
                                                if($status == 'Alfa') $bgClass = 'status-alfa';
                                            ?>
                                            <span class="badge badge-status <?= $bgClass ?>"><?= $status ?></span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= empty($row['keterangan']) ? '-' : $row['keterangan'] ?>
                                        </td>
                                    <?php else: ?>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['nama_pelanggaran'] ?></div>
                                            <?php if(!empty($row['deskripsi'])): ?>
                                                <small class="text-muted fst-italic">"<?= $row['deskripsi'] ?>"</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger rounded-pill">+<?= $row['poin'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php 
                                                $kat = $row['kategori'];
                                                $katClass = 'status-ringan';
                                                if($kat == 'Sedang') $katClass = 'status-sedang';
                                                if($kat == 'Berat') $katClass = 'status-berat';
                                            ?>
                                            <span class="badge badge-status <?= $katClass ?>"><?= $kat ?></span>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php elseif(isset($_GET['jenis'])): ?>
        <div class="card card-modern text-center py-5">
            <div class="card-body">
                <div class="mb-3">
                    <i class="bi bi-clipboard-x text-muted opacity-25" style="font-size: 4rem;"></i>
                </div>
                <h5 class="text-muted">Data Tidak Ditemukan</h5>
                <p class="text-muted small">Coba ubah filter rentang waktu atau kelas.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>
<?= $this->endSection() ?>