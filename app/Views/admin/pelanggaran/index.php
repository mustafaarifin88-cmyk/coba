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
        background: linear-gradient(135deg, #FF512F 0%, #DD2476 100%);
        padding: 25px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-add-new {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 12px;
        padding: 8px 20px;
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
        color: #DD2476;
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

    .badge-poin {
        background: #ffebee;
        color: #c62828;
        padding: 6px 15px;
        border-radius: 30px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 2px 5px rgba(198, 40, 40, 0.1);
    }

    .badge-kategori {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .kategori-ringan { background: #e8f5e9; color: #2e7d32; }
    .kategori-sedang { background: #fff8e1; color: #f57f17; }
    .kategori-berat { background: #ffebee; color: #c62828; }

    .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: none;
        transition: all 0.3s;
        margin: 0 3px;
    }

    .btn-edit { background: #e3f2fd; color: #1565c0; }
    .btn-edit:hover { background: #1565c0; color: white; transform: translateY(-2px); }

    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; transform: translateY(-2px); }
</style>

<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 class="fw-bold text-dark">Data Pelanggaran</h3>
                <p class="text-muted">Master data jenis pelanggaran dan poin kedisiplinan.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pelanggaran</li>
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

        <div class="card card-modern">
            <div class="card-header card-header-modern">
                <div>
                    <h5 class="mb-0 text-white"><i class="bi bi-exclamation-triangle-fill me-2"></i> Daftar Pelanggaran</h5>
                </div>
                <a href="<?= base_url('admin/pelanggaran/new') ?>" class="btn-add-new">
                    <i class="bi bi-plus-lg"></i> Tambah Data
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table class="table table-modern" id="table1">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Nama Pelanggaran</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Poin</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($pelanggaran as $p) : ?>
                                <tr>
                                    <td class="text-center"><?= $i++ ?></td>
                                    <td class="fw-bold text-dark"><?= $p['nama_pelanggaran'] ?></td>
                                    <td class="text-center">
                                        <?php 
                                            $katClass = 'kategori-ringan';
                                            if($p['kategori'] == 'Sedang') $katClass = 'kategori-sedang';
                                            if($p['kategori'] == 'Berat') $katClass = 'kategori-berat';
                                        ?>
                                        <span class="badge-kategori <?= $katClass ?>">
                                            <?= $p['kategori'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-poin">+<?= $p['poin'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('admin/pelanggaran/edit/' . $p['id']) ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <button onclick="confirmDelete(<?= $p['id'] ?>)" class="btn-action btn-delete" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                        <form id="delete-form-<?= $p['id'] ?>" action="<?= base_url('admin/pelanggaran/delete/' . $p['id']) ?>" method="get" class="d-none">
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
</div>

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data pelanggaran yang dihapus tidak dapat dikembalikan!",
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