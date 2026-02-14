<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - Absensi Online' : 'Absensi Online' ?></title>
    <link rel="icon" href="<?= base_url('assets/icon.ico') ?>" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/app-dark.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/compiled/css/iconly.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f2f7ff;
            transition: background-color 0.3s ease;
        }

        #main {
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #main-content {
            padding: 2rem;
            flex: 1;
            /* PERBAIKAN: Hapus transform, gunakan opacity saja agar Modal aman */
            animation: fadeIn 0.5s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        footer {
            margin-top: auto;
            padding: 1.5rem;
            text-align: center;
            color: #a0aec0;
            font-size: 0.9rem;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: #fff;
            margin-bottom: 2rem;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #f2f4f8;
            padding: 1.5rem;
            font-weight: 700;
            color: #25396f;
        }

        .card-body {
            padding: 1.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(67, 94, 190, 0.3);
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(67, 94, 190, 0.4);
            background: linear-gradient(135deg, #304aca 0%, #1a2a5e 100%);
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8; 
        }
    </style>
</head>

<body>
    <div id="app">
        <?php 
            $level = session()->get('level');
            if ($level == 'guru') {
                echo view('layout/sidebar_guru');
            } elseif ($level == 'siswa') {
                echo view('layout/sidebar_siswa');
            } else {
                echo view('layout/sidebar');
            }
        ?>
        
        <div id="main" class='layout-navbar'>
            <?= $this->include('layout/navbar') ?>
            
            <div id="main-content">
                <?= $this->renderSection('content') ?>
                
                <footer>
                    <div class="footer clearfix mb-0 text-muted">
                        <div class="float-start">
                            <p><?= date('Y') ?> &copy; Sistem Informasi Sekolah</p>
                        </div>
                        <div class="float-end">
                            <p>Crafted with <span class="text-danger"><i class="bi bi-heart-fill icon-mid"></i></span></p>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    
    <script src="<?= base_url('assets/static/js/components/dark.js') ?>"></script>
    <script src="<?= base_url('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') ?>"></script>
    <script src="<?= base_url('assets/compiled/js/app.js') ?>"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi kartu saat load
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = `all 0.5s ease ${index * 0.1}s`;
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            });

            // Logika Otomatis Tutup Sidebar di Mobile
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth < 1200) {
                setTimeout(() => {
                    if (sidebar && sidebar.classList.contains('active')) {
                        sidebar.classList.remove('active');
                    }
                }, 1000);
            }
        });
    </script>
</body>

</html>