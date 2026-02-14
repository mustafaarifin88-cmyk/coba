<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-stat {
        border: none;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        overflow: hidden;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
    }
    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }
    .stat-icon-wrapper {
        width: 55px;
        height: 55px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        margin-bottom: 15px;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .bg-gradient-purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-gradient-blue { background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%); }
    .bg-gradient-orange { background: linear-gradient(135deg, #FF512F 0%, #F09819 100%); }
    
    .schedule-card {
        border: none;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        border-left: 5px solid #eef2f7;
        position: relative;
        overflow: hidden;
    }
    .schedule-card:hover {
        border-left-color: #435ebe;
        box-shadow: 0 10px 25px rgba(67, 94, 190, 0.15);
        transform: translateX(5px);
    }
    .schedule-time {
        font-size: 0.85rem;
        font-weight: 700;
        color: #435ebe;
        background: rgba(67, 94, 190, 0.1);
        padding: 5px 12px;
        border-radius: 30px;
        display: inline-block;
        margin-bottom: 10px;
    }
    .welcome-banner {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        border-radius: 20px;
        padding: 30px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(67, 94, 190, 0.3);
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
</style>

<div class="page-content">
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-banner d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold text-white mb-1">Halo, <?= session()->get('nama') ?>! 👋</h3>
                    <p class="text-white-50 mb-0">Selamat beraktivitas, ini ringkasan hari Anda.</p>
                </div>
                <div class="text-end d-none d-md-block">
                    <h2 class="fw-bold text-white mb-0" id="live-clock"></h2>
                    <span class="badge bg-white text-primary rounded-pill px-3"><?= $hari_ini ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6 col-md-6 col-lg-3">
            <div class="card card-stat p-4">
                <div class="stat-icon-wrapper bg-gradient-purple">
                    <i class="bi bi-person-video3"></i>
                </div>
                <div>
                    <h6 class="text-muted fw-bold mb-1">Kelas Ajar</h6>
                    <h3 class="fw-bold text-dark mb-0"><?= $total_kelas ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-lg-3">
            <div class="card card-stat p-4">
                <div class="stat-icon-wrapper bg-gradient-blue">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <h6 class="text-muted fw-bold mb-1">Total Jurnal</h6>
                    <h3 class="fw-bold text-dark mb-0"><?= $total_jurnal ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-week me-2 text-primary"></i> Jadwal Hari Ini</h5>
                <span class="badge bg-light-secondary text-secondary"><?= count($jadwal_hari_ini) ?> Mata Pelajaran</span>
            </div>

            <?php if(empty($jadwal_hari_ini)): ?>
                <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-cup-hot text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="text-muted">Tidak ada jadwal mengajar hari ini</h5>
                        <p class="text-muted small">Silakan cek kembali jadwal atau nikmati hari libur Anda.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach($jadwal_hari_ini as $j): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="schedule-card p-4 h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="schedule-time">
                                        <i class="bi bi-clock me-1"></i> <?= substr($j['jam_mulai'], 0, 5) ?> - <?= substr($j['jam_selesai'], 0, 5) ?>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg">
                                            <li><a class="dropdown-item" href="<?= base_url('guru/presensi/scan/' . $j['id']) ?>"><i class="bi bi-qr-code-scan me-2 text-primary"></i> Scan Absen</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('guru/jurnal/new') ?>"><i class="bi bi-journal-plus me-2 text-success"></i> Isi Jurnal</a></li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <h5 class="fw-bold text-dark mb-1"><?= $j['nama_mapel'] ?></h5>
                                <p class="text-muted mb-4"><i class="bi bi-door-open-fill me-1 text-warning"></i> Kelas <?= $j['nama_kelas'] ?></p>
                                
                                <div class="mt-auto d-flex gap-2">
                                    <a href="<?= base_url('guru/presensi/scan/' . $j['id']) ?>" class="btn btn-primary rounded-pill w-100 fw-bold">
                                        <i class="bi bi-qr-code me-1"></i> Absen
                                    </a>
                                    <a href="<?= base_url('guru/jurnal/new') ?>" class="btn btn-outline-primary rounded-pill w-100 fw-bold">
                                        <i class="bi bi-journal-text me-1"></i> Jurnal
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const el = document.getElementById('live-clock');
        if(el) el.innerText = `${h}:${m}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
<?= $this->endSection() ?>