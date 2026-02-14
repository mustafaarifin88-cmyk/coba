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

    .badge-class {
        background: #e0e7ff;
        color: #435ebe;
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .badge-meeting {
        background: #fff3cd;
        color: #ffc107;
        padding: 5px 10px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .date-box {
        text-align: center;
        background: #f8f9fa;
        border-radius: 10px;
        padding: 5px 10px;
        border: 1px solid #eef2f7;
        min-width: 100px;
    }
    
    .date-day { font-weight: 800; font-size: 1.1rem; color: #25396f; line-height: 1; }
    .date-month { font-size: 0.75rem; color: #607080; text-transform: uppercase; letter-spacing: 1px; }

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

    .btn-edit { background: #e3f2fd; color: #1565c0; }
    .btn-edit:hover { background: #1565c0; color: white; transform: translateY(-2px); }

    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; transform: translateY(-2px); }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Jurnal Mengajar</h3>
            <p class="text-muted mb-0">Rekap kegiatan belajar mengajar harian.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Jurnal</li>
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
                <h5 class="mb-0 text-white fw-bold"><i class="bi bi-journal-text me-2"></i> Daftar Jurnal</h5>
                <p class="mb-0 text-white-50 small mt-1">Kelola catatan harian kelas</p>
            </div>
            <a href="<?= base_url('guru/jurnal/new') ?>" class="btn-add-new">
                <i class="bi bi-plus-lg"></i> Buat Jurnal
            </a>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-modern" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Kelas & Mapel</th>
                            <th>Materi Pembelajaran</th>
                            <th class="text-center" width="10%">Pertemuan</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($jurnal as $j) : ?>
                            <tr>
                                <td class="text-center text-muted fw-bold"><?= $i++ ?></td>
                                <td>
                                    <div class="date-box">
                                        <div class="date-day"><?= date('d', strtotime($j['tanggal'])) ?></div>
                                        <div class="date-month"><?= date('M Y', strtotime($j['tanggal'])) ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-1">
                                        <span class="badge-class"><?= $j['nama_kelas'] ?></span>
                                    </div>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 200px;">
                                        <?= $j['nama_mapel'] ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= $j['materi_pembelajaran'] ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge-meeting">Ke-<?= $j['pertemuan_ke'] ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('guru/jurnal/edit/' . $j['id']) ?>" class="btn-action btn-edit" title="Edit Jurnal">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $j['id'] ?>)" class="btn-action btn-delete" title="Hapus Jurnal">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-<?= $j['id'] ?>" action="<?= base_url('guru/jurnal/delete/' . $j['id']) ?>" method="get" class="d-none">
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
            title: 'Hapus Jurnal?',
            text: "Data jurnal dan absensi terkait akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff4c4c',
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