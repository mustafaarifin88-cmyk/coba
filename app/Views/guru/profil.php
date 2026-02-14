<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-profile {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        overflow: hidden;
        background: #fff;
        position: relative;
    }

    .profile-header-bg {
        height: 180px;
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        position: relative;
    }

    .profile-header-bg::after {
        content: '';
        position: absolute;
        bottom: -30px;
        left: 0;
        width: 100%;
        height: 60px;
        background: #fff;
        border-radius: 50% 50% 0 0;
    }

    .profile-img-container {
        width: 140px;
        height: 140px;
        margin: -80px auto 20px;
        position: relative;
        z-index: 2;
    }

    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        background: #fff;
    }

    .btn-camera {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #435ebe;
        color: white;
        border: 3px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(67, 94, 190, 0.3);
        transition: all 0.3s;
    }

    .btn-camera:hover {
        background: #25396f;
        transform: scale(1.1);
    }

    .form-label-custom {
        font-weight: 700;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 8px;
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
    
    .form-control-group-modern {
        border-left: none;
        border-radius: 0 12px 12px 0;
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
        width: 100%;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 94, 190, 0.3);
        background: linear-gradient(135deg, #304aca 0%, #1a2a5e 100%);
        color: white;
    }

    .info-badge {
        background: #e0e7ff;
        color: #435ebe;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 5px;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Profil Saya</h3>
            <p class="text-muted mb-0">Kelola informasi akun dan kata sandi.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="card card-profile">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success m-3 rounded-4 shadow-sm border-0 d-flex align-items-center">
                        <i class="bi bi-check-circle-fill fs-4 me-2"></i>
                        <div><?= session()->getFlashdata('success') ?></div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger m-3 rounded-4 shadow-sm border-0 d-flex align-items-center">
                        <i class="bi bi-exclamation-circle-fill fs-4 me-2"></i>
                        <div><?= session()->getFlashdata('error') ?></div>
                    </div>
                <?php endif; ?>

                <div class="profile-header-bg"></div>
                
                <form action="<?= base_url('guru/profil/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="card-body px-4 pb-5 pt-0">
                        <div class="text-center">
                            <div class="profile-img-container">
                                <img src="<?= base_url('uploads/foto_guru/' . ($user['foto'] ?: 'default.jpg')) ?>" 
                                     alt="Foto Profil" 
                                     class="profile-img" 
                                     id="preview-img"
                                     onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                                
                                <label for="foto" class="btn-camera" title="Ganti Foto">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                                <input type="file" id="foto" name="foto" class="d-none" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(this)">
                            </div>
                            
                            <h4 class="fw-bold text-dark mb-1"><?= $user['nama_guru'] ?></h4>
                            <div class="info-badge"><?= $user['jabatan'] ?></div>
                            <p class="text-muted small mb-4">NIP: <?= $user['nip'] ?></p>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-custom">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-modern"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" name="nama_guru" class="form-control form-control-modern form-control-group-modern <?= $validation->hasError('nama_guru') ? 'is-invalid' : '' ?>" value="<?= old('nama_guru', $user['nama_guru']) ?>" required>
                                    <div class="invalid-feedback"><?= $validation->getError('nama_guru') ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label-custom">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-modern"><i class="bi bi-at"></i></span>
                                    <input type="text" name="username" class="form-control form-control-modern form-control-group-modern <?= $validation->hasError('username') ? 'is-invalid' : '' ?>" value="<?= old('username', $user['username']) ?>" required>
                                    <div class="invalid-feedback"><?= $validation->getError('username') ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label-custom">No. WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-modern"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="no_wa" class="form-control form-control-modern form-control-group-modern <?= $validation->hasError('no_wa') ? 'is-invalid' : '' ?>" value="<?= old('no_wa', $user['no_wa']) ?>" required>
                                    <div class="invalid-feedback"><?= $validation->getError('no_wa') ?></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label-custom">Password Baru <small class="text-muted fw-normal">(Kosongkan jika tidak diganti)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-modern"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password" id="password" class="form-control form-control-modern <?= $validation->hasError('password') ? 'is-invalid' : '' ?>" placeholder="******" style="border-left: none;">
                                    <span class="input-group-text bg-white border-start-0" style="border: 2px solid #eef2f7; border-left: none; border-radius: 0 12px 12px 0; cursor: pointer;" id="togglePassword">
                                        <i class="bi bi-eye-slash text-muted"></i>
                                    </span>
                                    <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn btn-save py-3">
                                <i class="bi bi-check-circle-fill me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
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