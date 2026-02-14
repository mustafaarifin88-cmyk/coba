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

    .badge-poin {
        background: #ffebee;
        color: #c62828;
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 2px 5px rgba(198, 40, 40, 0.1);
    }

    .badge-kategori {
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .kategori-ringan { background: #e8f5e9; color: #2e7d32; }
    .kategori-sedang { background: #fff8e1; color: #f57f17; }
    .kategori-berat { background: #ffebee; color: #c62828; }

    .student-info {
        font-weight: 700;
        color: #25396f;
    }

    .class-info {
        font-size: 0.8rem;
        color: #607080;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 4px;
        margin-top: 4px;
        display: inline-block;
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

    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; transform: translateY(-2px); }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Catatan Kedisiplinan</h3>
            <p class="text-muted mb-0">Riwayat pelanggaran siswa yang Anda laporkan.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kedisiplinan</li>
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
                <h5 class="mb-0 text-white fw-bold"><i class="bi bi-shield-exclamation me-2"></i> Daftar Pelanggaran</h5>
                <p class="mb-0 text-white-50 small mt-1">Data pelanggaran siswa</p>
            </div>
            <a href="<?= base_url('guru/kedisiplinan/new') ?>" class="btn-add-new">
                <i class="bi bi-plus-lg"></i> Input Pelanggaran
            </a>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-modern" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="25%">Siswa</th>
                            <th>Pelanggaran</th>
                            <th class="text-center" width="10%">Poin</th>
                            <th class="text-center" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($pelanggaran as $p) : ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= date('d M Y', strtotime($p['tanggal'])) ?></div>
                                </td>
                                <td>
                                    <div class="student-info"><?= $p['nama_lengkap'] ?></div>
                                    <span class="class-info"><?= $p['nama_kelas'] ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1"><?= $p['nama_pelanggaran'] ?></div>
                                    <?php 
                                        $katClass = 'kategori-ringan';
                                        if($p['kategori'] == 'Sedang') $katClass = 'kategori-sedang';
                                        if($p['kategori'] == 'Berat') $katClass = 'kategori-berat';
                                    ?>
                                    <span class="badge badge-kategori <?= $katClass ?>"><?= $p['kategori'] ?></span>
                                    <?php if(!empty($p['deskripsi'])): ?>
                                        <div class="text-muted small mt-1 fst-italic text-truncate" style="max-width: 250px;">
                                            "<?= $p['deskripsi'] ?>"
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge-poin">+<?= $p['poin_saat_itu'] ?></span>
                                </td>
                                <td class="text-center">
                                    <button onclick="confirmDelete(<?= $p['id'] ?>)" class="btn-action btn-delete" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-<?= $p['id'] ?>" action="<?= base_url('guru/kedisiplinan/delete/' . $p['id']) ?>" method="get" class="d-none">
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
            title: 'Hapus Data?',
            text: "Data pelanggaran ini akan dihapus secara permanen.",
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