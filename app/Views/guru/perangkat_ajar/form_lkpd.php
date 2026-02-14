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
        background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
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
        border-color: #F09819;
        box-shadow: 0 0 0 4px rgba(240, 152, 25, 0.1);
    }

    .btn-save {
        background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(240, 152, 25, 0.2);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(240, 152, 25, 0.3);
        background: linear-gradient(135deg, #e04a2c 0%, #d68716 100%);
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

    .badge-lkpd {
        background: rgba(255, 255, 255, 0.2);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        backdrop-filter: blur(5px);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Form LKPD</h3>
            <p class="text-muted mb-0">Upload Lembar Kerja Peserta Didik.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/perangkat-ajar') ?>">Perangkat Ajar</a></li>
                    <li class="breadcrumb-item active" aria-current="page">LKPD</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card card-form">
                <div class="card-header card-header-gradient">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-white"><i class="bi bi-clipboard-check-fill me-2"></i> <?= isset($perangkat) ? 'Edit LKPD' : 'Upload LKPD' ?></h4>
                        <span class="badge-lkpd"><i class="bi bi-file-earmark-text"></i> Lembar Kerja</span>
                    </div>
                    <p class="text-white-50 mb-0 small mt-1">Lengkapi detail tugas siswa di bawah ini</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= isset($perangkat) ? base_url('guru/perangkat-ajar/update/' . $perangkat['id']) : base_url('guru/perangkat-ajar/create') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="jenis" value="LKPD">
                        
                        <div class="mb-4">
                            <label class="form-label-custom">Kelas & Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select form-control-modern <?= $validation->hasError('kelas_mapel') ? 'is-invalid' : '' ?>" name="kelas_mapel" required>
                                <option value="" disabled selected>-- Pilih Kelas & Mapel --</option>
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

                        <div class="mb-4">
                            <label class="form-label-custom">Judul LKPD <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control form-control-modern" value="<?= old('judul', isset($perangkat) ? $perangkat['judul'] : '') ?>" placeholder="Contoh: LKPD 1 - Struktur Sel" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom">Tujuan Pembelajaran (TP)</label>
                            <textarea name="tujuan_pembelajaran" class="form-control form-control-modern" rows="3" placeholder="Siswa mampu..."><?= old('tujuan_pembelajaran', isset($perangkat) ? $perangkat['tujuan_pembelajaran'] : '') ?></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Petunjuk Penggunaan</label>
                                <textarea name="petunjuk_penggunaan" class="form-control form-control-modern" rows="4" placeholder="Langkah-langkah pengerjaan..."><?= old('petunjuk_penggunaan', isset($perangkat) ? $perangkat['petunjuk_penggunaan'] : '') ?></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Kegiatan Pembelajaran</label>
                                <textarea name="kegiatan_pembelajaran" class="form-control form-control-modern" rows="4" placeholder="Deskripsi aktivitas siswa..."><?= old('kegiatan_pembelajaran', isset($perangkat) ? $perangkat['kegiatan_pembelajaran'] : '') ?></textarea>
                            </div>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded-4 border border-light">
                            <label class="form-label-custom mb-2">Upload File LKPD <span class="text-danger">*</span></label>
                            <input type="file" name="file_upload" class="form-control form-control-modern" accept=".pdf,.doc,.docx" <?= isset($perangkat) ? '' : 'required' ?>>
                            <small class="text-muted d-block mt-2">Format: PDF, Word (Doc/Docx). Maksimal 5MB.</small>
                            
                            <?php if(isset($perangkat) && $perangkat['file_path']): ?>
                                <div class="mt-2 p-2 bg-white rounded border d-flex align-items-center">
                                    <i class="bi bi-file-earmark-check-fill text-warning fs-4 me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">File Terupload:</small>
                                        <a href="<?= base_url('guru/perangkat-ajar/download/' . $perangkat['id']) ?>" target="_blank" class="fw-bold text-decoration-none text-dark">
                                            <?= $perangkat['file_path'] ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="invalid-feedback d-block"><?= $validation->getError('file_upload') ?></div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="<?= base_url('guru/perangkat-ajar') ?>" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-upload me-2"></i> Simpan LKPD
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>