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

    .input-group-text-modern {
        background: #f8f9fa;
        border: 2px solid #eef2f7;
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: #435ebe;
    }
    
    .form-control-modern-group {
        border-left: none;
        border-radius: 0 12px 12px 0;
    }

    .preview-container {
        width: 150px;
        height: 150px;
        border-radius: 20px;
        border: 2px dashed #eef2f7;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        background: #f8f9fa;
        margin: 0 auto;
    }

    .preview-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 class="fw-bold text-dark">Form Data Siswa</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/siswa') ?>">Data Siswa</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card card-form">
                <div class="card-header card-header-gradient">
                    <h4 class="mb-0 text-white"><i class="bi bi-person-badge me-2"></i> <?= isset($siswa) ? 'Edit Data Siswa' : 'Tambah Siswa Baru' ?></h4>
                    <p class="text-white-50 mb-0 small mt-1">Lengkapi informasi biodata dan akun siswa</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= isset($siswa) ? base_url('admin/siswa/update/' . $siswa['id']) : base_url('admin/siswa/create') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label-custom">NISN <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-modern <?= $validation->hasError('nisn') ? 'is-invalid' : '' ?>" name="nisn" value="<?= old('nisn', isset($siswa['nisn']) ? $siswa['nisn'] : '') ?>" placeholder="Nomor Induk Siswa Nasional" required>
                                        <div class="invalid-feedback"><?= $validation->getError('nisn') ?></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label-custom">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-modern <?= $validation->hasError('nama_lengkap') ? 'is-invalid' : '' ?>" name="nama_lengkap" value="<?= old('nama_lengkap', isset($siswa['nama_lengkap']) ? $siswa['nama_lengkap'] : '') ?>" placeholder="Nama lengkap siswa" required>
                                        <div class="invalid-feedback"><?= $validation->getError('nama_lengkap') ?></div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label-custom">Kelas <span class="text-danger">*</span></label>
                                        <select class="form-select form-control-modern <?= $validation->hasError('kelas_id') ? 'is-invalid' : '' ?>" name="kelas_id" required>
                                            <option value="" disabled selected>-- Pilih Kelas --</option>
                                            <?php foreach($kelas as $k): ?>
                                                <option value="<?= $k['id'] ?>" <?= (old('kelas_id', isset($siswa['kelas_id']) ? $siswa['kelas_id'] : '') == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback"><?= $validation->getError('kelas_id') ?></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label-custom">No. WhatsApp Ortu <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text input-group-text-modern"><i class="bi bi-whatsapp"></i></span>
                                            <input type="text" class="form-control form-control-modern form-control-modern-group <?= $validation->hasError('no_wa_ortu') ? 'is-invalid' : '' ?>" name="no_wa_ortu" value="<?= old('no_wa_ortu', isset($siswa['no_wa_ortu']) ? $siswa['no_wa_ortu'] : '') ?>" placeholder="08123456789" required>
                                            <div class="invalid-feedback"><?= $validation->getError('no_wa_ortu') ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 p-3 bg-light rounded-4 border border-light">
                                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-shield-lock me-2"></i>Akun Login</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label-custom">Username <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-modern <?= $validation->hasError('username') ? 'is-invalid' : '' ?>" name="username" value="<?= old('username', isset($siswa['username']) ? $siswa['username'] : '') ?>" placeholder="Username unik" required autocomplete="off">
                                            <div class="invalid-feedback"><?= $validation->getError('username') ?></div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label-custom">Password <?= isset($siswa) ? '<span class="text-muted fw-normal small">(Isi jika ingin ubah)</span>' : '<span class="text-danger">*</span>' ?></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control form-control-modern <?= $validation->hasError('password') ? 'is-invalid' : '' ?>" name="password" id="password" placeholder="Password login" <?= isset($siswa) ? '' : 'required' ?> autocomplete="new-password">
                                                <span class="input-group-text bg-white border-start-0" style="border: 2px solid #eef2f7; border-left: none; border-radius: 0 12px 12px 0; cursor: pointer;" id="togglePassword">
                                                    <i class="bi bi-eye-slash text-muted"></i>
                                                </span>
                                                <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="text-center mt-3">
                                    <label class="form-label-custom d-block mb-3">Foto Profil</label>
                                    <div class="preview-container mb-3 shadow-sm">
                                        <img src="<?= isset($siswa['foto']) && $siswa['foto'] != 'default.jpg' ? base_url('uploads/foto_siswa/' . $siswa['foto']) : base_url('assets/compiled/jpg/1.jpg') ?>" 
                                             id="preview-img" 
                                             class="preview-image" 
                                             alt="Preview Foto">
                                    </div>
                                    
                                    <div class="d-grid px-4">
                                        <label for="foto" class="btn btn-outline-primary btn-sm rounded-pill fw-bold">
                                            <i class="bi bi-camera me-1"></i> Pilih Foto
                                        </label>
                                        <input type="file" class="d-none" name="foto" id="foto" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(this)">
                                        <small class="text-muted mt-2" style="font-size: 0.75rem">Maks. 2MB (JPG/PNG)</small>
                                        <div class="text-danger small mt-1">
                                            <?= $validation->getError('foto') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('admin/siswa') ?>" class="btn btn-cancel">Batal</a>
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

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('bi-eye');
        this.querySelector('i').classList.toggle('bi-eye-slash');
    });
</script>
<?= $this->endSection() ?>