<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-form {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        overflow: hidden;
        background: #fff;
    }

    .card-header-gradient {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 30px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .card-header-gradient::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 120px;
        height: 120px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .card-header-gradient::after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: 20px;
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .form-label-custom {
        font-weight: 700;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .form-control-modern {
        border: 2px solid #eef2f7;
        border-radius: 12px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control-modern:focus {
        border-color: #435ebe;
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
    }

    .btn-save {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(67, 94, 190, 0.2);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 94, 190, 0.3);
        background: linear-gradient(135deg, #304aca 0%, #1a2a5e 100%);
        color: white;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        color: #475569;
    }

    .section-divider {
        height: 1px;
        background: #eef2f7;
        margin: 25px 0;
        position: relative;
    }
    
    .section-divider::after {
        content: 'Detail Informasi';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        padding: 0 15px;
        color: #94a3b8;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Form Perangkat Ajar</h3>
            <p class="text-muted mb-0">Upload Silabus, Modul Ajar, atau LKPD.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/perangkat-ajar') ?>">Perangkat Ajar</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card card-form">
                <div class="card-header card-header-gradient">
                    <h4 class="mb-0 text-white"><i class="bi bi-cloud-arrow-up me-2"></i> <?= isset($perangkat) ? 'Edit Dokumen' : 'Upload Dokumen Baru' ?></h4>
                    <p class="text-white-50 mb-0 small mt-1">Lengkapi form di bawah ini</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= isset($perangkat) ? base_url('guru/perangkat-ajar/update/' . $perangkat['id']) : base_url('guru/perangkat-ajar/create') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Kelas & Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern <?= $validation->hasError('kelas_mapel') ? 'is-invalid' : '' ?>" name="kelas_mapel" required>
                                    <option value="" disabled selected>-- Pilih --</option>
                                    <?php foreach($kelas_mapel as $km): ?>
                                        <?php 
                                            $val = $km['kelas_id'] . '_' . $km['mapel_id'];
                                            $selected = '';
                                            if(isset($perangkat) && $perangkat['kelas_id'] == $km['kelas_id'] && $perangkat['mapel_id'] == $km['mapel_id']) {
                                                $selected = 'selected';
                                            }
                                        ?>
                                        <option value="<?= $val ?>" <?= $selected ?>>
                                            <?= $km['nama_mapel'] ?> - <?= $km['nama_kelas'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?= $validation->getError('kelas_mapel') ?></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Jenis Perangkat <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern <?= $validation->hasError('jenis') ? 'is-invalid' : '' ?>" name="jenis" id="jenis_perangkat" onchange="toggleFields()" required>
                                    <option value="" disabled selected>-- Pilih Jenis --</option>
                                    <option value="Silabus" <?= (old('jenis', isset($perangkat) ? $perangkat['jenis'] : '') == 'Silabus') ? 'selected' : '' ?>>Silabus</option>
                                    <option value="Modul Ajar" <?= (old('jenis', isset($perangkat) ? $perangkat['jenis'] : '') == 'Modul Ajar') ? 'selected' : '' ?>>Modul Ajar (RPP)</option>
                                    <option value="LKPD" <?= (old('jenis', isset($perangkat) ? $perangkat['jenis'] : '') == 'LKPD') ? 'selected' : '' ?>>LKPD</option>
                                </select>
                                <div class="invalid-feedback"><?= $validation->getError('jenis') ?></div>
                            </div>
                        </div>

                        <div class="section-divider"></div>

                        <!-- FIELDS FOR SILABUS -->
                        <div id="field-silabus" class="d-none">
                            <div class="mb-3">
                                <label class="form-label-custom">Capaian Pembelajaran (CP)</label>
                                <textarea name="capaian_pembelajaran" class="form-control form-control-modern" rows="3"><?= old('capaian_pembelajaran', isset($perangkat) ? $perangkat['capaian_pembelajaran'] : '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Tujuan Pembelajaran (TP)</label>
                                <textarea name="tujuan_pembelajaran" class="form-control form-control-modern" rows="3"><?= old('tujuan_pembelajaran', isset($perangkat) ? $perangkat['tujuan_pembelajaran'] : '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Alur Tujuan Pembelajaran (ATP)</label>
                                <textarea name="alur_tujuan_pembelajaran" class="form-control form-control-modern" rows="3" placeholder="Minggu ke... Materi..."><?= old('alur_tujuan_pembelajaran', isset($perangkat) ? $perangkat['alur_tujuan_pembelajaran'] : '') ?></textarea>
                            </div>
                        </div>

                        <!-- FIELDS FOR MODUL AJAR -->
                        <div id="field-modul" class="d-none">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">Pertemuan Ke-</label>
                                    <input type="number" name="pertemuan_ke" class="form-control form-control-modern" value="<?= old('pertemuan_ke', isset($perangkat) ? $perangkat['pertemuan_ke'] : '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">Alokasi Waktu</label>
                                    <input type="text" name="alokasi_waktu" class="form-control form-control-modern" placeholder="Contoh: 2 x 45 Menit" value="<?= old('alokasi_waktu', isset($perangkat) ? $perangkat['alokasi_waktu'] : '') ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Materi Pokok</label>
                                <input type="text" name="materi_pokok" class="form-control form-control-modern" value="<?= old('materi_pokok', isset($perangkat) ? $perangkat['materi_pokok'] : '') ?>">
                            </div>
                        </div>

                        <!-- FIELDS FOR LKPD -->
                        <div id="field-lkpd" class="d-none">
                            <div class="mb-3">
                                <label class="form-label-custom">Judul LKPD</label>
                                <input type="text" name="judul" class="form-control form-control-modern" value="<?= old('judul', isset($perangkat) ? $perangkat['judul'] : '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Petunjuk Penggunaan</label>
                                <textarea name="petunjuk_penggunaan" class="form-control form-control-modern" rows="3"><?= old('petunjuk_penggunaan', isset($perangkat) ? $perangkat['petunjuk_penggunaan'] : '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Kegiatan Pembelajaran</label>
                                <textarea name="kegiatan_pembelajaran" class="form-control form-control-modern" rows="3"><?= old('kegiatan_pembelajaran', isset($perangkat) ? $perangkat['kegiatan_pembelajaran'] : '') ?></textarea>
                            </div>
                        </div>

                        <div class="mb-4 mt-4">
                            <label class="form-label-custom">Upload File (PDF/Word) <?= isset($perangkat) ? '' : '<span class="text-danger">*</span>' ?></label>
                            <input type="file" name="file_upload" class="form-control form-control-modern" accept=".pdf,.doc,.docx" <?= isset($perangkat) ? '' : 'required' ?>>
                            <?php if(isset($perangkat) && $perangkat['file_path']): ?>
                                <small class="text-muted d-block mt-2">
                                    <i class="bi bi-file-earmark-check me-1"></i> File saat ini: 
                                    <a href="<?= base_url('guru/perangkat-ajar/download/' . $perangkat['id']) ?>" target="_blank" class="text-decoration-none fw-bold"><?= $perangkat['file_path'] ?></a>
                                </small>
                            <?php endif; ?>
                            <div class="invalid-feedback"><?= $validation->getError('file_upload') ?></div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('guru/perangkat-ajar') ?>" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-upload me-2"></i> Simpan File
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFields() {
        const jenis = document.getElementById('jenis_perangkat').value;
        const silabus = document.getElementById('field-silabus');
        const modul = document.getElementById('field-modul');
        const lkpd = document.getElementById('field-lkpd');

        silabus.classList.add('d-none');
        modul.classList.add('d-none');
        lkpd.classList.add('d-none');

        if (jenis === 'Silabus') {
            silabus.classList.remove('d-none');
        } else if (jenis === 'Modul Ajar') {
            modul.classList.remove('d-none');
        } else if (jenis === 'LKPD') {
            lkpd.classList.remove('d-none');
        }
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', function() {
        toggleFields();
    });
</script>
<?= $this->endSection() ?>