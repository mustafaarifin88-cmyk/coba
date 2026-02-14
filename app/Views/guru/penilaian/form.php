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
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Form Penilaian</h3>
            <p class="text-muted mb-0">Buat atau edit data penilaian siswa.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/penilaian') ?>">Penilaian</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form</li>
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
                    <h4 class="mb-0 text-white"><i class="bi bi-clipboard-check me-2"></i> <?= isset($penilaian) ? 'Edit Penilaian' : 'Buat Penilaian Baru' ?></h4>
                    <p class="text-white-50 mb-0 small mt-1">Lengkapi informasi penilaian di bawah ini</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= isset($penilaian) ? base_url('guru/penilaian/update/' . $penilaian['id']) : base_url('guru/penilaian/create') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label class="form-label-custom">Nama Penilaian <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-modern <?= $validation->hasError('nama_penilaian') ? 'is-invalid' : '' ?>" name="nama_penilaian" value="<?= old('nama_penilaian', isset($penilaian['nama_penilaian']) ? $penilaian['nama_penilaian'] : '') ?>" placeholder="Contoh: Ulangan Harian 1, Tugas Kelompok..." required autofocus>
                            <div class="invalid-feedback"><?= $validation->getError('nama_penilaian') ?></div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Jenis Penilaian <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern <?= $validation->hasError('jenis_penilaian') ? 'is-invalid' : '' ?>" name="jenis_penilaian" required>
                                    <option value="" disabled selected>-- Pilih Jenis --</option>
                                    <?php 
                                    $jenis = ['Formatif', 'Sumatif', 'Proyek'];
                                    foreach($jenis as $j): 
                                    ?>
                                    <option value="<?= $j ?>" <?= (old('jenis_penilaian', isset($penilaian['jenis_penilaian']) ? $penilaian['jenis_penilaian'] : '') == $j) ? 'selected' : '' ?>><?= $j ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?= $validation->getError('jenis_penilaian') ?></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-modern <?= $validation->hasError('tanggal') ? 'is-invalid' : '' ?>" name="tanggal" value="<?= old('tanggal', isset($penilaian['tanggal']) ? $penilaian['tanggal'] : date('Y-m-d')) ?>" required>
                                <div class="invalid-feedback"><?= $validation->getError('tanggal') ?></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom">Kelas & Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select form-control-modern <?= $validation->hasError('kelas_mapel') ? 'is-invalid' : '' ?>" name="kelas_mapel" required>
                                <option value="" disabled selected>-- Pilih Kelas & Mapel --</option>
                                <?php foreach($kelas_mapel as $km): ?>
                                    <?php 
                                        $val = $km['kelas_id'] . '_' . $km['mapel_id'];
                                        $selected = '';
                                        if(isset($penilaian) && $penilaian['kelas_id'] == $km['kelas_id'] && $penilaian['mapel_id'] == $km['mapel_id']) {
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
                            <label class="form-label-custom">Keterangan (Opsional)</label>
                            <textarea class="form-control form-control-modern" name="keterangan" rows="3" placeholder="Catatan tambahan..."><?= old('keterangan', isset($penilaian['keterangan']) ? $penilaian['keterangan'] : '') ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('guru/penilaian') ?>" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-arrow-right-circle me-2"></i> Lanjut Input Nilai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>