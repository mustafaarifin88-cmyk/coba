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
    }

    .type-formatif { background: #e0e7ff; color: #435ebe; }
    .type-sumatif { background: #ffebee; color: #c62828; }
    .type-proyek { background: #e8f5e9; color: #2e7d32; }

    .class-info {
        font-weight: 700;
        color: #25396f;
        font-size: 0.9rem;
    }

    .mapel-info {
        color: #607080;
        font-size: 0.85rem;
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

    .btn-input { background: #e0f2f1; color: #009688; }
    .btn-input:hover { background: #009688; color: white; transform: translateY(-2px); }

    .btn-edit { background: #e3f2fd; color: #1565c0; }
    .btn-edit:hover { background: #1565c0; color: white; transform: translateY(-2px); }

    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; transform: translateY(-2px); }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Data Penilaian</h3>
            <p class="text-muted mb-0">Kelola nilai siswa (Formatif, Sumatif, Proyek).</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Penilaian</li>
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
                <h5 class="mb-0 text-white fw-bold"><i class="bi bi-clipboard-data me-2"></i> Daftar Penilaian</h5>
                <p class="mb-0 text-white-50 small mt-1">Klik Input Nilai untuk mengisi skor</p>
            </div>
            <a href="<?= base_url('guru/penilaian/new') ?>" class="btn-add-new">
                <i class="bi bi-plus-lg"></i> Buat Baru
            </a>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-modern" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Tanggal</th>
                            <th>Nama Penilaian</th>
                            <th>Kelas & Mapel</th>
                            <th>Keterangan</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($penilaian as $p) : ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $i++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= date('d M Y', strtotime($p['tanggal'])) ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1"><?= $p['nama_penilaian'] ?></div>
                                    <?php 
                                        $badgeClass = 'type-formatif';
                                        if($p['jenis_penilaian'] == 'Sumatif') $badgeClass = 'type-sumatif';
                                        if($p['jenis_penilaian'] == 'Proyek') $badgeClass = 'type-proyek';
                                    ?>
                                    <span class="badge badge-type <?= $badgeClass ?>"><?= $p['jenis_penilaian'] ?></span>
                                </td>
                                <td>
                                    <div class="class-info"><?= $p['nama_kelas'] ?></div>
                                    <div class="mapel-info"><?= $p['nama_mapel'] ?></div>
                                </td>
                                <td class="text-muted small">
                                    <?= empty($p['keterangan']) ? '-' : substr($p['keterangan'], 0, 50) . (strlen($p['keterangan']) > 50 ? '...' : '') ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('guru/penilaian/input/' . $p['id']) ?>" class="btn-action btn-input" title="Input Nilai">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('guru/penilaian/edit/' . $p['id']) ?>" class="btn-action btn-edit" title="Edit Data">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $p['id'] ?>)" class="btn-action btn-delete" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-<?= $p['id'] ?>" action="<?= base_url('guru/penilaian/delete/' . $p['id']) ?>" method="get" class="d-none">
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
            title: 'Hapus Penilaian?',
            text: "Data nilai siswa yang sudah diinput juga akan terhapus.",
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