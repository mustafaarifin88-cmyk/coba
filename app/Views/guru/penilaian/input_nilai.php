<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>
    .card-modern {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        background: #fff;
        overflow: hidden;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 30px;
        color: white;
        position: relative;
    }

    .card-header-modern::after {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .info-box {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        padding: 15px;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .form-control-score {
        border: 2px solid #eef2f7;
        border-radius: 10px;
        padding: 10px;
        text-align: center;
        font-weight: 700;
        font-size: 1.1rem;
        color: #435ebe;
        transition: all 0.3s;
        width: 100px;
        margin: 0 auto;
    }

    .form-control-score:focus {
        border-color: #435ebe;
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
        background: #f8f9fa;
    }

    .student-row {
        transition: background-color 0.2s;
        border-bottom: 1px solid #f2f4f8;
    }

    .student-row:hover {
        background-color: #fcfdff;
    }

    .student-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        object-fit: cover;
        background: #f1f5f9;
        border: 2px solid #fff;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }

    .sticky-footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: #fff;
        padding: 15px 20px;
        box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
        z-index: 999;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #eef2f7;
    }

    @media (min-width: 1200px) {
        .sticky-footer {
            left: 300px; 
            width: calc(100% - 300px);
        }
    }

    .btn-save-float {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(67, 94, 190, 0.3);
        transition: all 0.3s;
    }

    .btn-save-float:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 94, 190, 0.4);
        color: white;
    }

    .badge-info-custom {
        background: rgba(255,255,255,0.2);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .table-container {
        padding-bottom: 80px; 
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Input Nilai Siswa</h3>
            <p class="text-muted mb-0">Masukkan nilai untuk penilaian terpilih.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/penilaian') ?>">Penilaian</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Input</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card card-modern mb-4">
        <div class="card-header card-header-modern">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="mb-1 text-white fw-bold"><?= $penilaian['nama_penilaian'] ?></h4>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="badge-info-custom"><i class="bi bi-tag-fill"></i> <?= $penilaian['jenis_penilaian'] ?></span>
                        <span class="badge-info-custom"><i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($penilaian['tanggal'])) ?></span>
                    </div>
                </div>
                <div class="info-box text-end text-md-start">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white bg-opacity-25 p-2 rounded-3">
                            <i class="bi bi-journal-bookmark-fill fs-3 text-white"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small text-uppercase fw-bold ls-1">Mata Pelajaran</div>
                            <div class="text-white fw-bold"><?= $penilaian['nama_mapel'] ?></div>
                            <div class="text-white-50 small"><?= $penilaian['nama_kelas'] ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-modern table-container">
        <div class="card-body p-0">
            <form action="<?= base_url('guru/penilaian/save-grades/' . $penilaian['id']) ?>" method="post" id="formNilai">
                <?= csrf_field() ?>
                
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-people-fill me-2"></i> Daftar Siswa</h6>
                    <div class="input-group" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchSiswa" class="form-control border-start-0" placeholder="Cari siswa...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="px-4 py-3" width="5%">No</th>
                                <th class="px-4 py-3">Nama Siswa</th>
                                <th class="px-4 py-3 text-center" width="20%">Nilai (0-100)</th>
                            </tr>
                        </thead>
                        <tbody id="siswaList">
                            <?php $i = 1; foreach ($siswa as $s) : ?>
                                <tr class="student-row">
                                    <td class="px-4 fw-bold text-muted"><?= $i++ ?></td>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= base_url('uploads/foto_siswa/' . ($s['foto'] ?: 'default.jpg')) ?>" 
                                                 class="student-avatar me-3" 
                                                 onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                                            <div>
                                                <h6 class="mb-0 text-dark fw-bold nama-siswa"><?= $s['nama_lengkap'] ?></h6>
                                                <small class="text-muted"><?= $s['nisn'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 text-center">
                                        <?php 
                                            $nilai = isset($nilai_map[$s['id']]) ? $nilai_map[$s['id']] : '';
                                        ?>
                                        <input type="number" 
                                               name="nilai[<?= $s['id'] ?>]" 
                                               class="form-control form-control-score" 
                                               value="<?= $nilai ?>" 
                                               min="0" max="100" 
                                               step="0.01" 
                                               placeholder="0">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="sticky-footer">
                    <div class="d-none d-md-block text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Pastikan semua nilai terisi dengan benar sebelum menyimpan.
                    </div>
                    <div class="d-flex gap-2 w-100 w-md-auto justify-content-end">
                        <a href="<?= base_url('guru/penilaian') ?>" class="btn btn-light fw-bold border" style="border-radius: 12px; padding: 12px 20px;">Batal</a>
                        <button type="submit" class="btn btn-save-float w-50 w-md-auto">
                            <i class="bi bi-save-fill me-2"></i> Simpan Nilai
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchSiswa').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#siswaList tr');

        rows.forEach(row => {
            let name = row.querySelector('.nama-siswa').innerText.toLowerCase();
            if (name.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Auto-select text on focus
    document.querySelectorAll('.form-control-score').forEach(input => {
        input.addEventListener('focus', function() {
            this.select();
        });
    });
</script>
<?= $this->endSection() ?>