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
        background: #fff;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 25px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }

    .btn-add-new {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
        backdrop-filter: blur(5px);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-new:hover {
        background: white;
        color: #435ebe;
        transform: translateY(-2px);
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

    .badge-type {
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .type-silabus { background: #e0f2f1; color: #009688; }
    .type-modul { background: #e3f2fd; color: #1565c0; }
    .type-lkpd { background: #fff3e0; color: #ef6c00; }

    .file-icon {
        font-size: 2rem;
        color: #dc3545; 
        margin-right: 15px;
    }

    .doc-info h6 {
        font-weight: 700;
        margin-bottom: 2px;
        color: #25396f;
    }

    .doc-info span {
        font-size: 0.8rem;
        color: #607080;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: none;
        transition: all 0.3s;
        margin: 0 3px;
    }

    .btn-download { background: #e8f5e9; color: #2e7d32; }
    .btn-download:hover { background: #2e7d32; color: white; transform: translateY(-2px); }

    .btn-edit { background: #e3f2fd; color: #1565c0; }
    .btn-edit:hover { background: #1565c0; color: white; transform: translateY(-2px); }

    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; transform: translateY(-2px); }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Perangkat Ajar</h3>
            <p class="text-muted mb-0">Kelola Silabus, Modul Ajar, dan LKPD.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Perangkat Ajar</li>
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
            <div>
                <h5 class="mb-0 text-white fw-bold"><i class="bi bi-collection-fill me-2"></i> Arsip Dokumen</h5>
                <p class="mb-0 text-white-50 small mt-1">Daftar perangkat ajar yang telah diupload</p>
            </div>
            <a href="<?= base_url('guru/perangkat-ajar/new') ?>" class="btn-add-new">
                <i class="bi bi-cloud-arrow-up-fill"></i> Upload Baru
            </a>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-modern" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="35%">Dokumen</th>
                            <th width="15%">Jenis</th>
                            <th width="20%">Kelas & Mapel</th>
                            <th width="10%">Tanggal</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($perangkat as $p) : ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-file-earmark-pdf-fill file-icon"></i>
                                        <div class="doc-info">
                                            <h6 class="text-truncate" style="max-width: 200px;">
                                                <?= !empty($p['judul']) ? $p['judul'] : ($p['materi_pokok'] ?: 'Dokumen Tanpa Judul') ?>
                                            </h6>
                                            <span><?= !empty($p['pertemuan_ke']) ? 'Pertemuan Ke-' . $p['pertemuan_ke'] : 'Dokumen Umum' ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                        $badgeClass = 'type-silabus';
                                        $iconType = 'bi-book';
                                        if($p['jenis'] == 'Modul Ajar') { $badgeClass = 'type-modul'; $iconType = 'bi-journal-richtext'; }
                                        if($p['jenis'] == 'LKPD') { $badgeClass = 'type-lkpd'; $iconType = 'bi-clipboard-check'; }
                                    ?>
                                    <span class="badge badge-type <?= $badgeClass ?>">
                                        <i class="bi <?= $iconType ?>"></i> <?= $p['jenis'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $p['nama_mapel'] ?></div>
                                    <small class="text-muted"><?= $p['nama_kelas'] ?></small>
                                </td>
                                <td class="text-muted small">
                                    <?= date('d M Y', strtotime($p['created_at'])) ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('guru/perangkat-ajar/download/' . $p['id']) ?>" class="btn-action btn-download" title="Download" target="_blank">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <a href="<?= base_url('guru/perangkat-ajar/edit/' . $p['id']) ?>" class="btn-action btn-edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $p['id'] ?>)" class="btn-action btn-delete" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-<?= $p['id'] ?>" action="<?= base_url('guru/perangkat-ajar/delete/' . $p['id']) ?>" method="get" class="d-none">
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

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Dokumen?',
            text: "File perangkat ajar akan dihapus secara permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#c62828',
            cancelButtonColor: '#8592a3',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
<?= $this->endSection() ?>