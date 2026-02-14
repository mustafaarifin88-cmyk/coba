<?php 
    use App\Models\SekolahModel;
    helper('theme'); 
    
    // Ambil Data Sekolah
    $sekolahModel = new SekolahModel();
    $sekolah = $sekolahModel->first();
    $namaSekolah = $sekolah['nama_sekolah'] ?? 'SMKN 1 KRAS';
    $logoSekolah = ($sekolah && !empty($sekolah['logo'])) 
        ? base_url('uploads/logo/' . $sekolah['logo']) 
        : base_url('assets/compiled/png/logo_sekolah.png');

    // Theme Setting
    $theme = get_theme_setting(); 
    $bgStyle = ($theme['login_bg_type'] == 'image' && !empty($theme['login_bg_value'])) 
        ? "url('".base_url('uploads/theme/'.$theme['login_bg_value'])."')" 
        : ((!empty($theme['login_bg_value'])) ? $theme['login_bg_value'] : 'linear-gradient(135deg, #435ebe 0%, #25396f 100%)');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= $namaSekolah ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            background: <?= $bgStyle ?>;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .bg-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: -1;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 35px 30px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .school-logo {
            width: 85px;
            height: 85px;
            object-fit: contain;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }

        .school-name {
            font-weight: 800;
            color: #1e293b;
            font-size: 1.25rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }

        .login-subtitle {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .form-floating > .form-control {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding-left: 15px;
            height: 50px;
            background-color: #f8fafc;
            font-size: 0.95rem;
        }

        .form-floating > .form-control:focus {
            border-color: #435ebe;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
        }

        .form-floating > label {
            padding-left: 15px;
            padding-top: 13px;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .form-select {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            height: 50px;
            padding-left: 15px;
            padding-top: 10px; /* Adjusted padding */
            background-color: #f8fafc;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .btn-login {
            background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            margin-top: 15px;
            box-shadow: 0 10px 20px rgba(67, 94, 190, 0.2);
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(67, 94, 190, 0.3);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            cursor: pointer;
            color: #94a3b8;
        }

        .footer-copyright {
            margin-top: 20px;
            font-size: 0.75rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="bg-overlay"></div>

    <div class="login-container">
        <div class="login-card">
            <!-- Logo Sekolah -->
            <img src="<?= $logoSekolah ?>" alt="Logo Sekolah" class="school-logo">
            
            <!-- Nama Sekolah -->
            <h1 class="school-name"><?= $namaSekolah ?></h1>
            <p class="login-subtitle">Masuk untuk mengakses sistem</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 px-3 mb-3 rounded-3 small text-start border-0 bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-circle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2 px-3 mb-3 rounded-3 small text-start border-0 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/process') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-floating mb-3">
                    <select class="form-select pt-3 pb-2" id="tahun_ajaran" name="tahun_ajaran_id" required>
                        <?php if(isset($tahun_ajaran)): ?>
                            <?php foreach($tahun_ajaran as $ta): ?>
                                <option value="<?= $ta['id'] ?>" <?= $ta['is_active'] == 1 ? 'selected' : '' ?>>
                                    <?= $ta['tahun'] ?> - <?= $ta['semester'] ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <label for="tahun_ajaran">Tahun Ajaran</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autocomplete="off">
                    <label for="username">Username / NISN / NIP</label>
                </div>

                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                    <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                </div>

                <button type="submit" class="btn btn-login">
                    MASUK
                </button>
            </form>

            <div class="footer-copyright">
                &copy; <?= date('Y') ?> Aplikasi Sekolah.
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>