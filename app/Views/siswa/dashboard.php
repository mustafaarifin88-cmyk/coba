<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
        border-radius: 24px;
        padding: 35px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(240, 152, 25, 0.3);
        margin-bottom: 30px;
    }
    /* ... style lainnya tetap sama ... */
    .status-badge {
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .bg-soft-success { background: #d1e7dd; color: #0f5132; }
    .bg-soft-info { background: #cff4fc; color: #055160; }
    .bg-soft-warning { background: #fff3cd; color: #664d03; }
    .bg-soft-danger { background: #f8d7da; color: #842029; }
</style>

<div class="page-content">
    <div class="row">
        <div class="col-12">
            <div class="welcome-banner d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold text-white mb-1">Halo, <?= session()->get('nama') ?>! 🎓</h3>
                    <p class="text-white-50 mb-0">Statistik kehadiran Anda (Januari - Sekarang)</p>
                </div>
                <div class="text-end d-none d-md-block">
                    <h2 class="fw-bold text-white mb-0" id="clock"></h2>
                    <span class="badge bg-white text-warning rounded-pill px-3"><?= date('d F Y') ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-stat p-3">
                <div class="d-flex flex-column h-100">
                    <div class="stat-icon-wrapper bg-soft-success mb-2">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h2 class="fw-bold text-dark mb-0"><?= $stat['hadir'] ?></h2>
                    <span class="text-muted small">Total Hadir</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat p-3">
                <div class="d-flex flex-column h-100">
                    <div class="stat-icon-wrapper bg-soft-info mb-2">
                        <i class="bi bi-thermometer-half"></i>
                    </div>
                    <h2 class="fw-bold text-dark mb-0"><?= $stat['sakit'] ?></h2>
                    <span class="text-muted small">Sakit</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat p-3">
                <div class="d-flex flex-column h-100">
                    <div class="stat-icon-wrapper bg-soft-warning mb-2">
                        <i class="bi bi-envelope-paper-fill"></i>
                    </div>
                    <h2 class="fw-bold text-dark mb-0"><?= $stat['izin'] ?></h2>
                    <span class="text-muted small">Izin</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat p-3">
                <div class="d-flex flex-column h-100">
                    <div class="stat-icon-wrapper bg-soft-danger mb-2">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <h2 class="fw-bold text-dark mb-0"><?= $stat['alfa'] ?></h2>
                    <span class="text-muted small">Alfa / Tanpa Ket</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-stat poin-card p-4" style="background: #fff5f5; border: 2px dashed #fc8181; border-radius: 20px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-danger fw-bold mb-0">Poin Pelanggaran</h6>
                            <small class="text-muted">Total akumulasi poin disiplin</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <h2 class="text-danger fw-bolder mb-0"><?= $stat['poin'] ?></h2>
                        <span class="badge bg-danger">Poin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-stat">
                <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">Riwayat Absensi Terakhir</h5>
                    <a href="<?= base_url('siswa/laporan?jenis=absensi') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <?php if(empty($riwayat)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x text-muted opacity-25" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Belum ada data absensi.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($riwayat as $r): ?>
                                <div class="list-group-item d-flex align-items-center p-3">
                                    <div class="date-box bg-light border rounded-3 text-center me-3 p-2" style="min-width: 60px;">
                                        <div class="fw-bold fs-5 text-dark" style="line-height:1"><?= date('d', strtotime($r['tanggal'])) ?></div>
                                        <small class="text-muted text-uppercase" style="font-size: 0.65rem;"><?= date('M', strtotime($r['tanggal'])) ?></small>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <?php 
                                                $namaHari = [
                                                    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
                                                    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
                                                ];
                                                $day = date('l', strtotime($r['tanggal']));
                                            ?>
                                            <h6 class="mb-0 fw-bold text-dark"><?= $namaHari[$day] ?? $day ?></h6>
                                            <?php
                                                $statusClass = 'bg-soft-success text-success';
                                                if($r['status'] == 'Sakit') $statusClass = 'bg-soft-info text-info';
                                                if($r['status'] == 'Izin') $statusClass = 'bg-soft-warning text-warning';
                                                if($r['status'] == 'Alfa') $statusClass = 'bg-soft-danger text-danger';
                                                if($r['status'] == 'Terlambat') $statusClass = 'bg-soft-warning text-danger';
                                            ?>
                                            <span class="status-badge <?= $statusClass ?>"><?= $r['status'] ?></span>
                                        </div>
                                        <div class="d-flex align-items-center text-muted small">
                                            <div class="me-3"><i class="bi bi-box-arrow-in-right me-1 text-success"></i> <?= $r['jam_masuk'] ?: '--:--' ?></div>
                                            <div><i class="bi bi-box-arrow-left me-1 text-danger"></i> <?= $r['jam_pulang'] ?: '--:--' ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const el = document.getElementById('clock');
        if(el) el.innerText = `${h}:${m}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
<?= $this->endSection() ?>