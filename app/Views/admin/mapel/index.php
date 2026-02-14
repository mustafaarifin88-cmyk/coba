<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/compiled/css/table-datatable-jquery.css') ?>">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Mata Pelajaran</h3>
                <p class="text-subtitle text-muted">Data Mata Pelajaran Sekolah</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Mata Pelajaran</li>
                    </ol>
                </nav>
            </div>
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

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Mapel</h5>
            <button type="button" class="btn btn-primary" onclick="openModal('add')">
                <i class="bi bi-plus-lg"></i> Tambah Mapel
            </button>
        </div>
        <div class="card-body">
            <table class="table" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Mapel</th>
                        <th>Nama Mapel</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($data as $row) : ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $row['kode_mapel'] ?></td>
                            <td><?= $row['nama_mapel'] ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning" onclick='openModal("edit", <?= json_encode($row) ?>)'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?= $row['id'] ?>" action="<?= base_url('admin/mapel/delete/' . $row['id']) ?>" method="get" class="d-none"></form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/mapel/save') ?>" method="post">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="id">
                    
                    <div class="mb-3">
                        <label class="form-label">Kode Mapel</label>
                        <input type="text" name="kode_mapel" id="kode_mapel" class="form-control" required placeholder="Contoh: MTK">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" id="nama_mapel" class="form-control" required placeholder="Contoh: Matematika">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/extensions/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/static/js/pages/datatables.js') ?>"></script>

<script>
    var myModal;

    // PERBAIKAN: Memindahkan Modal ke Body agar tidak tertutup
    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('modalForm');
        if(modalEl) {
            document.body.appendChild(modalEl);
            myModal = new bootstrap.Modal(modalEl);
        }
    });

    function openModal(mode, data = null) {
        const title = document.getElementById('modalTitle');
        const idInput = document.getElementById('id');
        const kodeInput = document.getElementById('kode_mapel');
        const namaInput = document.getElementById('nama_mapel');

        if (mode === 'edit') {
            title.innerText = 'Edit Mata Pelajaran';
            idInput.value = data.id;
            kodeInput.value = data.kode_mapel;
            namaInput.value = data.nama_mapel;
        } else {
            title.innerText = 'Tambah Mata Pelajaran';
            idInput.value = '';
            kodeInput.value = '';
            namaInput.value = '';
        }
        
        if(myModal) {
            myModal.show();
        }
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
<?= $this->endSection() ?>