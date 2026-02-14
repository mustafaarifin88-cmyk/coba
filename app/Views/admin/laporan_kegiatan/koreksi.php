<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-1 text-primary fw-bold">Koreksi Kegiatan</h3>
            <p class="text-muted mb-0">Input manual atau edit absensi Sholat/Ekskul.</p>
        </div>
        <a href="<?= base_url('admin/laporan-kegiatan') ?>" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="page-content">
    
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="get">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold mb-1">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $p_tanggal ?? date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold mb-1">Kategori</label>
                        <select name="kategori" id="kategori_filter" class="form-select" onchange="toggleKegiatan()" required>
                            <option value="">-- Pilih --</option>
                            <option value="sholat" <?= ($p_kategori == 'sholat') ? 'selected' : '' ?>>Sholat</option>
                            <option value="ekskul" <?= ($p_kategori == 'ekskul') ? 'selected' : '' ?>>Ekskul</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold mb-1">Nama Kegiatan</label>
                        <select name="kegiatan_id" id="kegiatan_sholat" class="form-select <?= ($p_kategori == 'ekskul') ? 'd-none' : '' ?>">
                            <?php foreach($sholat as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= ($p_kegiatan_id == $s['id']) ? 'selected' : '' ?>><?= $s['nama_sholat'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="kegiatan_id" id="kegiatan_ekskul" class="form-select <?= ($p_kategori != 'ekskul') ? 'd-none' : '' ?>" disabled>
                            <?php foreach($ekskul as $e): ?>
                                <option value="<?= $e['id'] ?>" <?= ($p_kegiatan_id == $e['id']) ? 'selected' : '' ?>><?= $e['nama_ekskul'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold mb-1">Kelas</label>
                        <select name="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= ($p_kelas_id == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i> Tampilkan Siswa</button>
            </form>
        </div>
    </div>

    <?php if(!empty($data_siswa)): ?>
    <form action="<?= base_url('admin/laporan-kegiatan/process-koreksi') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="tanggal" value="<?= $p_tanggal ?>">
        <input type="hidden" name="kategori" value="<?= $p_kategori ?>">
        <input type="hidden" name="kegiatan_id" value="<?= $p_kegiatan_id ?>">
        <input type="hidden" name="kelas_id" value="<?= $p_kelas_id ?>">
        <input type="hidden" name="nama_kegiatan" value="<?= $nama_kegiatan ?>">

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Siswa</h5>
                <button type="submit" class="btn btn-success px-4"><i class="bi bi-save me-2"></i> Simpan Semua</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center px-4" width="5%">No</th>
                                <th class="px-4">Nama Siswa</th>
                                <th class="text-center">NISN</th>
                                <th class="text-center" width="30%">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($data_siswa as $row): ?>
                            <tr>
                                <td class="text-center px-4"><?= $no++ ?></td>
                                <td class="px-4 fw-bold"><?= $row['nama_lengkap'] ?></td>
                                <td class="text-center"><?= $row['nisn'] ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <?php 
                                            $sts = $row['status'];
                                            $uid = $row['user_id'];
                                        ?>
                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="hadir_<?= $uid ?>" value="Hadir" <?= $sts == 'Hadir' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-success btn-sm" for="hadir_<?= $uid ?>">Hadir</label>

                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="sakit_<?= $uid ?>" value="Sakit" <?= $sts == 'Sakit' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-info btn-sm" for="sakit_<?= $uid ?>">Sakit</label>

                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="izin_<?= $uid ?>" value="Izin" <?= $sts == 'Izin' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-warning btn-sm" for="izin_<?= $uid ?>">Izin</label>

                                        <input type="radio" class="btn-check" name="status[<?= $uid ?>]" id="alfa_<?= $uid ?>" value="Alfa" <?= $sts == 'Alfa' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger btn-sm" for="alfa_<?= $uid ?>">Alfa</label>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>
    function toggleKegiatan() {
        const kat = document.getElementById('kategori_filter').value;
        const sholat = document.getElementById('kegiatan_sholat');
        const ekskul = document.getElementById('kegiatan_ekskul');

        if(kat === 'sholat') {
            sholat.classList.remove('d-none');
            sholat.disabled = false;
            ekskul.classList.add('d-none');
            ekskul.disabled = true;
        } else if(kat === 'ekskul') {
            ekskul.classList.remove('d-none');
            ekskul.disabled = false;
            sholat.classList.add('d-none');
            sholat.disabled = true;
        }
    }
</script>
<?= $this->endSection() ?>