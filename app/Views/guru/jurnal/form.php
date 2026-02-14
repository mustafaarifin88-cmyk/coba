<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-form { border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); overflow: hidden; background: #fff; }
    .card-header-gradient { background: linear-gradient(135deg, #435ebe 0%, #25396f 100%); padding: 30px; color: white; position: relative; overflow: hidden; }
    .card-header-gradient::before { content: ''; position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%; }
    .card-header-gradient::after { content: ''; position: absolute; bottom: -20px; left: 20px; width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 50%; }
    .form-label-custom { font-weight: 700; color: #555; margin-bottom: 8px; font-size: 0.9rem; }
    .form-control-modern { border: 2px solid #eef2f7; border-radius: 12px; padding: 12px 15px; font-size: 0.95rem; transition: all 0.3s; }
    .form-control-modern:focus { border-color: #435ebe; box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1); }
    .btn-save { background: linear-gradient(135deg, #435ebe 0%, #25396f 100%); border: none; border-radius: 12px; padding: 12px 30px; font-weight: 600; color: white; transition: all 0.3s; box-shadow: 0 5px 15px rgba(67, 94, 190, 0.2); }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(67, 94, 190, 0.3); background: linear-gradient(135deg, #304aca 0%, #1a2a5e 100%); color: white; }
    .btn-cancel { background: #f1f5f9; color: #64748b; border: none; border-radius: 12px; padding: 12px 25px; font-weight: 600; transition: all 0.3s; }
    .btn-cancel:hover { background: #e2e8f0; color: #475569; }
    .section-title { font-size: 1.1rem; font-weight: 800; color: #25396f; margin-bottom: 20px; display: flex; align-items: center; }
    .section-title::after { content: ''; flex: 1; height: 2px; background: #eef2f7; margin-left: 15px; }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Form Jurnal</h3>
            <p class="text-muted mb-0">Isi detail pembelajaran.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/jurnal') ?>">Jurnal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            <div class="card card-form">
                <div class="card-header card-header-gradient">
                    <h4 class="mb-0 text-white"><i class="bi bi-journal-plus me-2"></i> <?= isset($jurnal) ? 'Edit Jurnal' : 'Jurnal Baru' ?></h4>
                    <p class="text-white-50 mb-0 small mt-1">Lengkapi data di bawah ini</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= isset($jurnal) ? base_url('guru/jurnal/update/' . $jurnal['id']) : base_url('guru/jurnal/create') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="section-title"><i class="bi bi-info-circle-fill me-2 text-primary"></i> Informasi Umum</div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Jadwal Pelajaran <span class="text-danger">*</span></label>
                                <?php if(isset($jurnal)): ?>
                                    <input type="text" class="form-control form-control-modern bg-light" value="<?= $jurnal['hari'] ?>, <?= $jurnal['nama_mapel'] ?> - <?= $jurnal['nama_kelas'] ?>" readonly>
                                    <input type="hidden" name="jadwal_id" value="<?= $jurnal['jadwal_id'] ?>">
                                <?php else: ?>
                                    <select class="form-select form-control-modern <?= $validation->hasError('jadwal_id') ? 'is-invalid' : '' ?>" name="jadwal_id" id="jadwal_id" required>
                                        <option value="" disabled selected>-- Pilih Jadwal --</option>
                                        <?php foreach($jadwal as $j): ?>
                                            <option value="<?= $j['id'] ?>" <?= old('jadwal_id') == $j['id'] ? 'selected' : '' ?>>
                                                <?= $j['hari'] ?> | <?= $j['nama_mapel'] ?> - <?= $j['nama_kelas'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback"><?= $validation->getError('jadwal_id') ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label-custom">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-modern <?= $validation->hasError('tanggal') ? 'is-invalid' : '' ?>" name="tanggal" value="<?= old('tanggal', isset($jurnal['tanggal']) ? $jurnal['tanggal'] : date('Y-m-d')) ?>" required>
                                <div class="invalid-feedback"><?= $validation->getError('tanggal') ?></div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label-custom">Pertemuan Ke <span class="text-danger">*</span></label>
                                <input type="number" class="form-control form-control-modern <?= $validation->hasError('pertemuan_ke') ? 'is-invalid' : '' ?>" name="pertemuan_ke" value="<?= old('pertemuan_ke', isset($jurnal['pertemuan_ke']) ? $jurnal['pertemuan_ke'] : '') ?>" placeholder="Contoh: 1" min="1" required>
                                <div class="invalid-feedback"><?= $validation->getError('pertemuan_ke') ?></div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Materi Pembelajaran <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-modern <?= $validation->hasError('materi_pembelajaran') ? 'is-invalid' : '' ?>" name="materi_pembelajaran" rows="3" placeholder="Pokok bahasan..." required><?= old('materi_pembelajaran', isset($jurnal['materi_pembelajaran']) ? $jurnal['materi_pembelajaran'] : '') ?></textarea>
                                <div class="invalid-feedback"><?= $validation->getError('materi_pembelajaran') ?></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Tujuan Pembelajaran <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-modern <?= $validation->hasError('tujuan_pembelajaran') ? 'is-invalid' : '' ?>" name="tujuan_pembelajaran" rows="3" placeholder="Siswa dapat..." required><?= old('tujuan_pembelajaran', isset($jurnal['tujuan_pembelajaran']) ? $jurnal['tujuan_pembelajaran'] : '') ?></textarea>
                                <div class="invalid-feedback"><?= $validation->getError('tujuan_pembelajaran') ?></div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label-custom">Metode / Model Pembelajaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-modern <?= $validation->hasError('metode_model') ? 'is-invalid' : '' ?>" name="metode_model" value="<?= old('metode_model', isset($jurnal['metode_model']) ? $jurnal['metode_model'] : '') ?>" placeholder="Contoh: Problem Based Learning, Diskusi" required>
                                <div class="invalid-feedback"><?= $validation->getError('metode_model') ?></div>
                            </div>
                        </div>

                        <div class="section-title"><i class="bi bi-lightbulb-fill me-2 text-warning"></i> Refleksi & Catatan</div>

                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label-custom">Refleksi Guru</label>
                                <textarea class="form-control form-control-modern" name="refleksi_guru" rows="3" placeholder="Catatan refleksi..."><?= old('refleksi_guru', isset($jurnal['refleksi_guru']) ? $jurnal['refleksi_guru'] : '') ?></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label-custom">Hasil Formatif</label>
                                <textarea class="form-control form-control-modern" name="hasil_formatif" rows="3" placeholder="Kemajuan siswa..."><?= old('hasil_formatif', isset($jurnal['hasil_formatif']) ? $jurnal['hasil_formatif'] : '') ?></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label-custom">Catatan Diferensiasi</label>
                                <textarea class="form-control form-control-modern" name="catatan_diferensiasi" rows="3" placeholder="Penanganan khusus..."><?= old('catatan_diferensiasi', isset($jurnal['catatan_diferensiasi']) ? $jurnal['catatan_diferensiasi'] : '') ?></textarea>
                            </div>
                        </div>

                        <div class="alert alert-light-primary border-primary d-flex align-items-center mb-3" role="alert">
                            <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                            <div>Untuk mengoreksi kehadiran siswa, silakan gunakan menu <b>Koreksi Kehadiran Mapel</b>.</div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('guru/jurnal') ?>" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle-fill me-2"></i> Simpan Jurnal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>