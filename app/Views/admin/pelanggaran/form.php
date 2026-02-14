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
        background: linear-gradient(135deg, #FF512F 0%, #DD2476 100%);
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
        border-color: #DD2476;
        box-shadow: 0 0 0 4px rgba(221, 36, 118, 0.1);
    }

    .btn-save {
        background: linear-gradient(135deg, #FF512F 0%, #DD2476 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(221, 36, 118, 0.2);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(221, 36, 118, 0.3);
        background: linear-gradient(135deg, #e43d1a 0%, #ba165f 100%);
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

<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 class="fw-bold text-dark">Form Data Pelanggaran</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pelanggaran') ?>">Data Pelanggaran</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="card card-form">
                <div class="card-header card-header-gradient">
                    <h4 class="mb-0 text-white"><i class="bi bi-exclamation-octagon me-2"></i> <?= isset($pelanggaran) ? 'Edit Pelanggaran' : 'Tambah Pelanggaran Baru' ?></h4>
                    <p class="text-white-50 mb-0 small mt-1">Isi detail jenis pelanggaran dan poin kedisiplinan</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= isset($pelanggaran) ? base_url('admin/pelanggaran/update/' . $pelanggaran['id']) : base_url('admin/pelanggaran/create') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label class="form-label-custom">Nama Pelanggaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-modern <?= $validation->hasError('nama_pelanggaran') ? 'is-invalid' : '' ?>" name="nama_pelanggaran" value="<?= old('nama_pelanggaran', isset($pelanggaran['nama_pelanggaran']) ? $pelanggaran['nama_pelanggaran'] : '') ?>" placeholder="Contoh: Terlambat Masuk Kelas" required>
                            <div class="invalid-feedback"><?= $validation->getError('nama_pelanggaran') ?></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom">Poin Pelanggaran <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-control-modern <?= $validation->hasError('poin') ? 'is-invalid' : '' ?>" name="poin" value="<?= old('poin', isset($pelanggaran['poin']) ? $pelanggaran['poin'] : '') ?>" placeholder="Contoh: 10" min="1" required>
                                    <span class="input-group-text bg-light border-0 fw-bold text-muted" style="border: 2px solid #eef2f7; border-left: none; border-radius: 0 12px 12px 0;">Poin</span>
                                    <div class="invalid-feedback"><?= $validation->getError('poin') ?></div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern <?= $validation->hasError('kategori') ? 'is-invalid' : '' ?>" name="kategori" required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    <?php 
                                    $kategori = ['Ringan', 'Sedang', 'Berat'];
                                    foreach($kategori as $k): 
                                    ?>
                                    <option value="<?= $k ?>" <?= (old('kategori', isset($pelanggaran['kategori']) ? $pelanggaran['kategori'] : '') == $k) ? 'selected' : '' ?>><?= $k ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?= $validation->getError('kategori') ?></div>
                            </div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('admin/pelanggaran') ?>" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle-fill me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>