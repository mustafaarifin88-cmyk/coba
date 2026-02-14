<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Jadwal Pelajaran</h3>
                <p class="text-subtitle text-muted">Input Data Jadwal Pelajaran</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/jadwal-pelajaran') ?>">Jadwal Pelajaran</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Jadwal</h4>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/jadwal-pelajaran/save') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= isset($jadwal['id']) ? $jadwal['id'] : '' ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-select" required>
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            <?php foreach($tahun_ajaran as $ta): ?>
                                <option value="<?= $ta['id'] ?>" <?= (isset($jadwal['tahun_ajaran_id']) && $jadwal['tahun_ajaran_id'] == $ta['id']) || $ta['is_active'] ? 'selected' : '' ?>>
                                    <?= $ta['tahun'] ?> - <?= $ta['semester'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= (isset($jadwal['kelas_id']) && $jadwal['kelas_id'] == $k['id']) ? 'selected' : '' ?>>
                                    <?= $k['nama_kelas'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php foreach($mapel as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= (isset($jadwal['mapel_id']) && $jadwal['mapel_id'] == $m['id']) ? 'selected' : '' ?>>
                                    <?= $m['nama_mapel'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Guru Pengampu</label>
                        <select name="guru_id" class="form-select" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach($guru as $g): ?>
                                <option value="<?= $g['id'] ?>" <?= (isset($jadwal['guru_id']) && $jadwal['guru_id'] == $g['id']) ? 'selected' : '' ?>>
                                    <?= $g['nama_guru'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Hari</label>
                        <select name="hari" class="form-select" required>
                            <?php 
                            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                            foreach($days as $d): 
                            ?>
                                <option value="<?= $d ?>" <?= (isset($jadwal['hari']) && $jadwal['hari'] == $d) ? 'selected' : '' ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="<?= isset($jadwal['jam_mulai']) ? $jadwal['jam_mulai'] : '' ?>" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="<?= isset($jadwal['jam_selesai']) ? $jadwal['jam_selesai'] : '' ?>" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="<?= base_url('admin/jadwal-pelajaran') ?>" class="btn btn-light-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>