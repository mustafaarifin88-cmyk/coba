<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-class {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-class:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(67, 94, 190, 0.15);
    }

    .card-class::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, #435ebe, #25396f);
    }

    .class-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
        color: #435ebe;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .card-class:hover .class-icon-wrapper {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        color: #fff;
        transform: scale(1.1) rotate(5deg);
    }

    .class-title {
        font-weight: 800;
        color: #25396f;
        font-size: 1.25rem;
        margin-bottom: 5px;
    }

    .class-subtitle {
        color: #607080;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .stats-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 10px 15px;
        margin-top: auto;
        border: 1px solid #eef2f7;
    }

    .btn-detail {
        background: rgba(67, 94, 190, 0.1);
        color: #435ebe;
        font-weight: 700;
        border-radius: 12px;
        padding: 12px;
        width: 100%;
        border: none;
        transition: all 0.3s;
        margin-top: 20px;
        text-align: center;
        text-decoration: none;
        display: block;
    }

    .btn-detail:hover {
        background: #435ebe;
        color: #fff;
    }

    .empty-state-img {
        max-width: 250px;
        opacity: 0.8;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Kelas Ajar Saya</h3>
            <p class="text-muted mb-0">Daftar kelas yang Anda ampu semester ini.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kelas</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <?php if (empty($kelas)) : ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <div class="mb-4">
                    <i class="bi bi-person-workspace text-muted opacity-25" style="font-size: 5rem;"></i>
                </div>
                <h4 class="text-dark fw-bold">Belum Ada Kelas</h4>
                <p class="text-muted">Anda belum memiliki jadwal mengajar di semester aktif ini.</p>
            </div>
        </div>
    <?php else : ?>
        <div class="row">
            <?php foreach ($kelas as $k) : ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card-class p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="class-icon-wrapper shadow-sm">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <span class="badge bg-light-primary text-primary rounded-pill px-3 py-2">
                                <?= $k['jurusan'] ?>
                            </span>
                        </div>
                        
                        <h4 class="class-title"><?= $k['nama_kelas'] ?></h4>
                        <p class="class-subtitle mb-3">Tahun Ajaran Aktif</p>

                        <div class="stats-box d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-clock-history me-2 text-warning"></i>
                                <span class="fw-bold text-dark"><?= $k['total_jam'] ?></span>
                                <span class="small ms-1">Jam/Minggu</span>
                            </div>
                        </div>

                        <a href="<?= base_url('guru/kelas/detail/' . $k['id']) ?>" class="btn-detail">
                            Lihat Detail Siswa <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>