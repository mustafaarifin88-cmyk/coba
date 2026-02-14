<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-modern {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        background: #fff;
        overflow: hidden;
    }
    .card-header-modern {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 25px;
        color: white;
    }
    .btn-check-custom {
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 5px 12px;
    }
    .btn-check:checked + .btn-outline-success { background-color: #198754; color: white; }
    .btn-check:checked + .btn-outline-info { background-color: #0dcaf0; color: white; }
    .btn-check:checked + .btn-outline-warning { background-color: #ffc107; color: black; }
    .btn-check:checked + .btn-outline-danger { background-color: #dc3545; color: white; }
    .student-row:hover { background-color: #f8f9fa; }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Koreksi Kehadiran Mapel</h3>
            <p class="text-muted mb-0">Input atau edit absensi siswa per mata pelajaran.</p>
        </div>
    </div>
</div>

<div class="page-content">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success shadow-sm mb-4"><i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <!-- Filter -->
    <div class="card card-modern mb-4">
        <div class="card-header card-header-modern">
            <h5 class="mb-0 text-white"><i class="bi bi-funnel-fill me-2"></i> Filter Data</h5>
        </div>
        <div class="card-body p-4">
            <form action="" method="get">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold mb-2">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $filter['tanggal'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold mb-2">Kelas</label>
                        <select name="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach($kelas_list as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= ($filter['kelas_id'] == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold mb-2">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php foreach($mapel_list as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= ($filter['mapel_id'] == $m['id']) ? 'selected' : '' ?>><?= $m['nama_mapel'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i> Tampilkan Siswa</button>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <?php if(!empty($data_siswa)): ?>
    <form action="<?= base_url('guru/koreksi-mapel/process') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="tanggal" value="<?= $filter['tanggal'] ?>">
        <input type="hidden" name="kelas_id" value="<?= $filter['kelas_id'] ?>">
        <input type="hidden" name="mapel_id" value="<?= $filter['mapel_id'] ?>">
        <!-- Ambil jadwal_id dari data pertama (karena semua siswa di kelas/mapel/hari yg sama punya jadwal_id sama) -->
        <input type="hidden" name="jadwal_id" value="<?= $data_siswa[0]['jadwal_id'] ?>">

        <div class="card card-modern">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 fw-bold">Daftar Siswa</h5>
                <button type="submit" class="btn btn-success px-4 rounded-pill fw-bold"><i class="bi bi-save me-2"></i> Simpan Perubahan</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="text-center px-4" width="5%">No</th>
                                <th class="px-4">Nama Siswa</th>
                                <th class="text-center" width="40%">Status Kehadiran</th>
                                <th class="px-4" width="25%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($data_siswa as $row): ?>
                            <tr class="student-row">
                                <td class="text-center px-4 fw-bold"><?= $no++ ?></td>
                                <td class="px-4">
                                    <div class="fw-bold text-dark"><?= $row['nama_lengkap'] ?></div>
                                    <small class="text-muted"><?= $row['nisn'] ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <?php $sts = $row['status']; $uid = $row['user_id']; ?>
                                        
                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="h_<?= $uid ?>" value="Hadir" <?= $sts == 'Hadir' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-success btn-check-custom" for="h_<?= $uid ?>">Hadir</label>

                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="s_<?= $uid ?>" value="Sakit" <?= $sts == 'Sakit' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-info btn-check-custom" for="s_<?= $uid ?>">Sakit</label>

                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="i_<?= $uid ?>" value="Izin" <?= $sts == 'Izin' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-warning btn-check-custom" for="i_<?= $uid ?>">Izin</label>

                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="a_<?= $uid ?>" value="Alfa" <?= $sts == 'Alfa' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger btn-check-custom" for="a_<?= $uid ?>">Alfa</label>
                                    </div>
                                </td>
                                <td class="px-4">
                                    <input type="text" class="form-control form-control-sm border-0 bg-light" name="keterangan[<?= $uid ?>]" value="<?= $row['keterangan'] == 'Tanpa Keterangan' ? '' : $row['keterangan'] ?>" placeholder="Catatan...">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
    <?php elseif(isset($_GET['kelas_id'])): ?>
        <div class="alert alert-info mt-4 text-center">
            <i class="bi bi-info-circle me-2"></i> Jadwal tidak ditemukan untuk kriteria ini pada tanggal tersebut.
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>