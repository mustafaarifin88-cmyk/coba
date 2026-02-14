<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/compiled/css/table-datatable-jquery.css') ?>">

<style>
    .badge-status { padding: 6px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; }
    .status-hadir { background: #d1e7dd; color: #0f5132; }
    .status-sakit { background: #cff4fc; color: #055160; }
    .status-izin { background: #fff3cd; color: #664d03; }
    .status-alfa { background: #f8d7da; color: #842029; }
    .status-terlambat { background: #fff3cd; color: #ffc107; }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Laporan Saya</h3>
            <p class="text-muted mb-0">Lihat rekapitulasi kehadiran dan kedisiplinan Anda.</p>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card card-modern mb-4">
        <div class="card-body p-4">
            <form action="" method="get">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label-custom fw-bold">Jenis Laporan</label>
                        <select name="jenis" class="form-select" required>
                            <option value="absensi" <?= ($filter['jenis'] == 'absensi') ? 'selected' : '' ?>>Riwayat Absensi</option>
                            <option value="pelanggaran" <?= ($filter['jenis'] == 'pelanggaran') ? 'selected' : '' ?>>Riwayat Pelanggaran</option>
                        </select>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label-custom fw-bold">Rentang Waktu</label>
                        <div class="d-flex gap-2">
                            <label class="btn btn-outline-secondary btn-sm flex-fill <?= ($filter['range'] == '1_minggu') ? 'active' : '' ?>">
                                <input type="radio" name="range" value="1_minggu" class="d-none" onchange="this.form.submit()" <?= ($filter['range'] == '1_minggu') ? 'checked' : '' ?>> 1 Minggu
                            </label>
                            <label class="btn btn-outline-secondary btn-sm flex-fill <?= ($filter['range'] == '1_bulan') ? 'active' : '' ?>">
                                <input type="radio" name="range" value="1_bulan" class="d-none" onchange="this.form.submit()" <?= ($filter['range'] == '1_bulan') ? 'checked' : '' ?>> 1 Bulan
                            </label>
                            <label class="btn btn-outline-secondary btn-sm flex-fill <?= ($filter['range'] == '1_tahun') ? 'active' : '' ?>">
                                <input type="radio" name="range" value="1_tahun" class="d-none" onchange="this.form.submit()" <?= ($filter['range'] == '1_tahun') ? 'checked' : '' ?>> 1 Tahun
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if(!empty($laporan)): ?>
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table class="table table-hover" id="table1">
                        <thead>
                            <?php if($filter['jenis'] == 'absensi'): ?>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Jam Masuk</th>
                                    <th class="text-center">Jam Pulang</th>
                                    <th class="text-center">Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th>Tanggal</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Guru Pelapor</th>
                                    <th class="text-center">Poin</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($laporan as $row) : ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                                        <small class="text-muted"><?= date('l', strtotime($row['tanggal'])) ?></small>
                                    </td>
                                    
                                    <?php if($filter['jenis'] == 'absensi'): ?>
                                        <td class="text-center text-success fw-bold">
                                            <?= ($row['jam_masuk'] && $row['jam_masuk'] != '-') ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?>
                                        </td>
                                        <td class="text-center text-danger fw-bold">
                                            <?= ($row['jam_pulang'] && $row['jam_pulang'] != '-') ? date('H:i', strtotime($row['jam_pulang'])) : '-' ?>
                                        </td>
                                        <td class="text-center">
                                            <?php 
                                                $status = $row['status'];
                                                $bgClass = 'status-alfa'; // Default Alfa
                                                if($status == 'Hadir') $bgClass = 'status-hadir';
                                                if($status == 'Sakit') $bgClass = 'status-sakit';
                                                if($status == 'Izin') $bgClass = 'status-izin';
                                                if($status == 'Terlambat') $bgClass = 'status-terlambat';
                                            ?>
                                            <span class="badge badge-status <?= $bgClass ?>"><?= $status ?></span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= empty($row['keterangan']) ? '-' : $row['keterangan'] ?>
                                        </td>
                                    <?php else: ?>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['nama_pelanggaran'] ?></div>
                                            <small class="text-muted fst-italic">"<?= $row['deskripsi'] ?>"</small>
                                        </td>
                                        <td><?= $row['nama_guru'] ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-danger rounded-pill">+<?= $row['poin'] ?></span>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>
<?= $this->endSection() ?>