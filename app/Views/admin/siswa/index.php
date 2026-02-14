<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/compiled/css/table-datatable-jquery.css') ?>">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .card-modern {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 25px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-import {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 12px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s;
        backdrop-filter: blur(5px);
        margin-right: 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-import:hover {
        background: white;
        color: #435ebe;
        transform: translateY(-2px);
    }

    .btn-add-new {
        background: white;
        color: #435ebe;
        border: none;
        border-radius: 12px;
        padding: 8px 20px;
        font-weight: 700;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-add-new:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        background: #f8f9fa;
        color: #25396f;
    }

    .table-modern thead th {
        background-color: #f8f9fa;
        color: #607080;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        border-bottom: 2px solid #eef2f7;
        padding: 15px;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f4f8;
        font-size: 0.95rem;
    }

    .table-modern tbody tr:hover {
        background-color: #fcfdff;
    }

    .avatar-wrapper {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #eef2f7;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .avatar-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        transition: all 0.3s;
        margin: 0 2px;
    }

    .btn-edit { background: #e3f2fd; color: #1565c0; }
    .btn-edit:hover { background: #1565c0; color: white; }

    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; }

    .btn-qr { background: #e8f5e9; color: #2e7d32; }
    .btn-qr:hover { background: #2e7d32; color: white; }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Data Siswa</h3>
            <p class="text-muted mb-0">Manajemen data siswa dan kelas.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Siswa</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <?php if (session()->getFlashdata('success')) : ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 3000,
                showConfirmButton: false
            })
        </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
            })
        </script>
    <?php endif; ?>

    <div class="card card-modern">
        <div class="card-header card-header-modern">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 text-white fw-bold"><i class="bi bi-people-fill me-2"></i> Daftar Siswa</h5>
            </div>
            <div>
                <!-- Tombol Import -->
                <button type="button" class="btn btn-import" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i> Import Excel
                </button>
                <a href="<?= base_url('admin/siswa/new') ?>" class="btn-add-new">
                    <i class="bi bi-plus-lg"></i> Tambah Baru
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-modern" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="30%">Nama Siswa & NISN</th>
                            <th>Kelas</th>
                            <th>No. Ortu</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($siswa as $s) : ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-wrapper me-3">
                                            <img src="<?= base_url('uploads/foto_siswa/' . ($s['foto'] ?: 'default.jpg')) ?>" 
                                                 alt="Foto" 
                                                 onerror="this.src='<?= base_url('assets/compiled/jpg/1.jpg') ?>'">
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark"><?= $s['nama_lengkap'] ?></h6>
                                            <small class="text-muted"><i class="bi bi-card-heading me-1"></i> <?= $s['nisn'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light-primary text-primary px-3 py-2 rounded-pill">
                                        <?= $s['nama_kelas'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($s['no_wa_ortu']): ?>
                                        <a href="https://wa.me/<?= $s['no_wa_ortu'] ?>" target="_blank" class="text-success text-decoration-none fw-bold">
                                            <i class="bi bi-whatsapp me-1"></i> <?= $s['no_wa_ortu'] ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button onclick="showQrModal('<?= base_url('uploads/qr/' . $s['qr_code']) ?>', '<?= $s['nama_lengkap'] ?>')" class="btn-action btn-qr" title="Lihat QR Code">
                                        <i class="bi bi-qr-code"></i>
                                    </button>
                                    <a href="<?= base_url('admin/siswa/edit/' . $s['id']) ?>" class="btn-action btn-edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $s['id'] ?>)" class="btn-action btn-delete" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-<?= $s['id'] ?>" action="<?= base_url('admin/siswa/delete/' . $s['id']) ?>" method="get" class="d-none">
                                        <?= csrf_field() ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="importModalLabel"><i class="bi bi-file-earmark-excel-fill me-2"></i> Import Data Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/siswa/import') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <?= csrf_field() ?>
                    <div class="text-center mb-4">
                        <div class="bg-light-success p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-cloud-upload-fill fs-1 text-success"></i>
                        </div>
                        <p class="text-muted mb-2">Upload file Excel (.xlsx) sesuai format template.</p>
                        
                        <!-- TOMBOL DOWNLOAD TEMPLATE -->
                        <a href="<?= base_url('admin/siswa/download-template') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">
                            <i class="bi bi-download me-1"></i> Download Template Excel
                        </a>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">File Excel</label>
                        <input type="file" name="file_excel" class="form-control form-control-lg" required accept=".xlsx, .xls">
                    </div>

                    <div class="alert alert-light-warning d-flex align-items-center border-warning border-opacity-25" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-4 text-warning"></i>
                        <div class="small">
                            Pastikan urutan kolom sesuai dengan template yang diunduh.
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-upload me-2"></i> Proses Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Lihat QR -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-body text-center p-4">
                <h6 class="fw-bold mb-3 text-dark" id="qrModalTitle">QR Code</h6>
                <div class="bg-light p-3 rounded-3 mb-3 d-inline-block">
                    <img src="" id="qrModalImg" class="img-fluid rounded" style="max-width: 200px;">
                </div>
                <div class="d-grid">
                    <a href="" id="downloadLink" class="btn btn-primary rounded-pill" download>
                        <i class="bi bi-download me-2"></i> Download
                    </a>
                </div>
                <button type="button" class="btn btn-link text-muted text-decoration-none mt-2" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>

<script>
    // Memindahkan Modal ke Body agar tidak tertutup Backdrop
    document.addEventListener('DOMContentLoaded', function() {
        const modals = ['importModal', 'qrModal'];
        modals.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                document.body.appendChild(el);
            }
        });
    });

    function showQrModal(url, nama) {
        document.getElementById('qrModalImg').src = url;
        document.getElementById('qrModalTitle').innerText = nama;
        document.getElementById('downloadLink').href = url;
        var myModal = new bootstrap.Modal(document.getElementById('qrModal'));
        myModal.show();
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Data?', text: "Data siswa yang dihapus tidak dapat dikembalikan!", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ff4c4c', cancelButtonColor: '#8592a3',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) document.getElementById('delete-form-' + id).submit();
        })
    }
</script>
<?= $this->endSection() ?>