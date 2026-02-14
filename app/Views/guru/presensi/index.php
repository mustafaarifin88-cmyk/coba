<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-schedule {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border-left: 5px solid #435ebe;
    }

    .card-schedule:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(67, 94, 190, 0.15);
    }

    .time-badge {
        background: rgba(67, 94, 190, 0.1);
        color: #435ebe;
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 10px;
    }

    .class-info {
        font-size: 1.1rem;
        font-weight: 800;
        color: #25396f;
        margin-bottom: 2px;
    }

    .mapel-info {
        color: #607080;
        font-size: 0.95rem;
    }

    .btn-scan {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        width: 100%;
        margin-top: 15px;
        transition: all 0.3s;
        display: block;
        text-align: center;
        text-decoration: none;
    }

    .btn-scan:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 94, 190, 0.3);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #a0aec0;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 15px;
        display: block;
        opacity: 0.3;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Presensi Harian</h3>
            <p class="text-muted mb-0"><?= $hari ?? date('d F Y') ?></p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Presensi</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger mb-4 border-0 shadow-sm">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($jadwal)) : ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body empty-state">
                <i class="bi bi-calendar-x"></i>
                <h5 class="fw-bold">Tidak Ada Jadwal Mengajar Hari Ini</h5>
                <p class="mb-0">Silakan cek kembali jadwal Anda atau nikmati hari ini.</p>
            </div>
        </div>
    <?php else : ?>
        <div class="row">
            <?php foreach ($jadwal as $j) : ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card-schedule p-4 h-100">
                        <div class="time-badge">
                            <i class="bi bi-clock me-1"></i> 
                            <?= substr($j['jam_mulai'], 0, 5) ?> - <?= substr($j['jam_selesai'], 0, 5) ?>
                        </div>
                        
                        <h4 class="class-info"><?= $j['nama_kelas'] ?></h4>
                        <div class="mapel-info mb-2">
                            <i class="bi bi-book me-2 text-primary"></i> <?= $j['nama_mapel'] ?>
                        </div>
                        
                        <hr class="border-light my-3">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= base_url('guru/presensi/scan/' . $j['id']) ?>" class="btn-scan">
                                <i class="bi bi-qr-code-scan me-2"></i> Mulai Scan Absen
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>