<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/compiled/css/table-datatable-jquery.css') ?>">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Tahun Ajaran</h3>
                <p class="text-subtitle text-muted">Manajemen Tahun Ajaran & Semester</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tahun Ajaran</li>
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
            <h5 class="card-title mb-0">Daftar Tahun Ajaran</h5>
            <button type="button" class="btn btn-primary" onclick="openModal('add')">
                <i class="bi bi-plus-lg"></i> Tambah Baru
            </button>
        </div>
        <div class="card-body">
            <table class="table" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahun</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($data as $row) : ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $row['tahun'] ?></td>
                            <td><?= $row['semester'] ?></td>
                            <td>
                                <?php if ($row['is_active'] == 1) : ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['is_active'] == 0) : ?>
                                    <a href="<?= base_url('admin/tahun-ajaran/active/' . $row['id']) ?>" class="btn btn-sm btn-success" title="Aktifkan">
                                        <i class="bi bi-check-circle"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?= $row['id'] ?>" action="<?= base_url('admin/tahun-ajaran/delete/' . $row['id']) ?>" method="get" class="d-none"></form>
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
                <h5 class="modal-title" id="modalTitle">Tambah Tahun Ajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/tahun-ajaran/create') ?>" method="post">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Tahun (Contoh: 2023/2024)</label>
                        <input type="text" name="tahun" id="inputTahun" class="form-control" required placeholder="YYYY/YYYY">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Semester</label>
                        <select name="semester" id="inputSemester" class="form-select" required>
                            <option value="Gasal">Gasal</option>
                            <option value="Genap">Genap</option>
                        </select>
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
    
    document.addEventListener('DOMContentLoaded', function() {
        // PERBAIKAN PENTING:
        // Pindahkan modal ke dalam <body> agar tidak terpengaruh oleh CSS parent (z-index/transform)
        const modalElement = document.getElementById('modalForm');
        if (modalElement) {
            document.body.appendChild(modalElement);
            myModal = new bootstrap.Modal(modalElement);
        }
    });

    function openModal(mode) {
        if (mode === 'add') {
            document.getElementById('inputTahun').value = '';
            document.getElementById('inputSemester').value = 'Gasal';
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