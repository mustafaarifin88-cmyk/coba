<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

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

    .select2-container--bootstrap-5 .select2-selection {
        border: 2px solid #eef2f7;
        border-radius: 12px;
        padding: 12px 15px;
        height: auto;
        font-size: 0.95rem;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding: 0;
        color: #495057;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border-color: #eef2f7;
        border-radius: 12px;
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

    .point-display {
        font-size: 1.2rem;
        font-weight: 800;
        color: #dc3545;
        background: #fff5f5;
        padding: 10px;
        border-radius: 12px;
        text-align: center;
        border: 2px solid #fed7d7;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Input Pelanggaran</h3>
            <p class="text-muted mb-0">Catat pelanggaran disiplin siswa.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/kedisiplinan') ?>">Kedisiplinan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Input</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card card-form">
                <div class="card-header card-header-gradient">
                    <h4 class="mb-0 text-white"><i class="bi bi-shield-exclamation me-2"></i> Form Pelanggaran</h4>
                    <p class="text-white-50 mb-0 small mt-1">Isi data siswa dan jenis pelanggaran</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('guru/kedisiplinan/create') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Pilih Kelas <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern select2" id="kelas_id" name="kelas_id" required>
                                    <option value="" disabled selected>-- Pilih Kelas --</option>
                                    <?php foreach($kelas as $k): ?>
                                        <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Nama Siswa <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern select2" id="siswa_id" name="siswa_id" required disabled>
                                    <option value="" disabled selected>-- Pilih Siswa --</option>
                                </select>
                                <div class="invalid-feedback d-block" id="loading-siswa" style="display: none !important;">
                                    <i class="bi bi-arrow-repeat spin"></i> Memuat data siswa...
                                </div>
                            </div>
                        </div>

                        <hr class="border-light my-4">

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom">Jenis Pelanggaran <span class="text-danger">*</span></label>
                                <select class="form-select form-control-modern select2" name="pelanggaran_id" id="pelanggaran_id" required>
                                    <option value="" disabled selected>-- Pilih Pelanggaran --</option>
                                    <?php foreach($master_pelanggaran as $mp): ?>
                                        <option value="<?= $mp['id'] ?>" data-poin="<?= $mp['poin'] ?>">
                                            <?= $mp['nama_pelanggaran'] ?> (<?= $mp['kategori'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label-custom">Tanggal Kejadian <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-modern" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label-custom">Poin Penalti</label>
                                <input type="text" class="form-control point-display" id="poin_display" value="0" readonly>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom">Deskripsi / Catatan Tambahan</label>
                            <textarea class="form-control form-control-modern" name="deskripsi" rows="3" placeholder="Jelaskan kronologi singkat..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('guru/kedisiplinan') ?>" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> Laporkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        $('#kelas_id').on('change', function() {
            const kelasId = $(this).val();
            const siswaSelect = $('#siswa_id');
            const loading = $('#loading-siswa');

            siswaSelect.html('<option value="" disabled selected>-- Pilih Siswa --</option>').prop('disabled', true);
            loading.show();

            if(kelasId) {
                fetch('<?= base_url('guru/kedisiplinan/get-siswa/') ?>' + kelasId)
                    .then(response => response.json())
                    .then(data => {
                        let options = '<option value="" disabled selected>-- Pilih Siswa --</option>';
                        data.forEach(siswa => {
                            options += `<option value="${siswa.id}">${siswa.nama_lengkap} (${siswa.nisn})</option>`;
                        });
                        siswaSelect.html(options).prop('disabled', false);
                        loading.hide();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        loading.hide();
                        alert('Gagal memuat data siswa');
                    });
            }
        });

        $('#pelanggaran_id').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const poin = selectedOption.data('poin');
            $('#poin_display').val(poin ? '+' + poin : '0');
        });
    });
</script>
<?= $this->endSection() ?>