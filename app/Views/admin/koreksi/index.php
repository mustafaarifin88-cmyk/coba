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
        background: #fff;
        overflow: hidden;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 25px;
        color: white;
    }

    .form-label-custom {
        font-weight: 700;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control-modern, .form-select-modern {
        border: 2px solid #eef2f7;
        border-radius: 12px;
        padding: 10px 15px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control-modern:focus, .form-select-modern:focus {
        border-color: #435ebe;
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
    }

    .btn-filter {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(67, 94, 190, 0.2);
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 94, 190, 0.3);
        background: linear-gradient(135deg, #304aca 0%, #1a2a5e 100%);
        color: white;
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

    .badge-status {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-hadir { background: #d1e7dd; color: #0f5132; }
    .status-sakit { background: #cff4fc; color: #055160; }
    .status-izin { background: #fff3cd; color: #664d03; }
    .status-alfa { background: #f8d7da; color: #842029; }
    .status-terlambat { background: #fff3cd; color: #ffc107; }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-1">Koreksi Absensi</h3>
            <p class="text-muted mb-0">Perbaiki data absensi atau input manual massal.</p>
        </div>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Koreksi</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content">
    <?php if (session()->getFlashdata('success')) : ?>
        <script>Swal.fire('Berhasil', '<?= session()->getFlashdata('success') ?>', 'success')</script>
    <?php endif; ?>

    <!-- Filter Card -->
    <div class="card card-modern mb-4">
        <div class="card-header card-header-modern">
            <h5 class="mb-0 text-white"><i class="bi bi-funnel-fill me-2"></i> Filter Data</h5>
        </div>
        <div class="card-body p-4">
            <form action="<?= base_url('admin/koreksi/filter') ?>" method="get">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label-custom">Tipe User</label>
                        <select name="user_type" id="user_type" class="form-select form-select-modern" required onchange="toggleKelas()">
                            <option value="guru" <?= (isset($_GET['user_type']) && $_GET['user_type'] == 'guru') ? 'selected' : '' ?>>Guru</option>
                            <option value="siswa" <?= (isset($_GET['user_type']) && $_GET['user_type'] == 'siswa') ? 'selected' : '' ?>>Siswa</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3" id="wrapper_kelas" style="<?= (isset($_GET['user_type']) && $_GET['user_type'] == 'siswa') ? '' : 'display:none;' ?>">
                        <label class="form-label-custom">Kelas</label>
                        <select name="kelas_id" class="form-select form-select-modern">
                            <option value="">-- Semua Kelas --</option>
                            <?php foreach($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= (isset($_GET['kelas_id']) && $_GET['kelas_id'] == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label-custom">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" class="form-control form-control-modern" value="<?= isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label-custom">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" class="form-control form-control-modern" value="<?= isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-filter">
                        <i class="bi bi-search me-2"></i> Tampilkan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if(isset($data_absensi)): ?>
    <!-- Result Table -->
    <div class="card card-modern">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
            <h5 class="fw-bold mb-0">Hasil Pencarian</h5>
            <div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" onclick="openBulkEdit()">
                    <i class="bi bi-pencil-square me-1"></i> Edit Terpilih
                </button>
                <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" onclick="bulkDelete()">
                    <i class="bi bi-trash me-1"></i> Hapus Terpilih
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <form id="bulkForm" action="<?= base_url('admin/koreksi/process') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" id="bulk_action">
                <input type="hidden" name="bulk_status" id="bulk_status_input">
                <input type="hidden" name="bulk_jam_masuk" id="bulk_jam_masuk_input">
                <input type="hidden" name="bulk_jam_pulang" id="bulk_jam_pulang_input">
                <input type="hidden" name="bulk_keterangan" id="bulk_keterangan_input">
                
                <!-- Hidden inputs untuk redirect balik -->
                <input type="hidden" name="redirect_url" value="<?= current_url() . '?' . $_SERVER['QUERY_STRING'] ?>">

                <div class="table-responsive p-3">
                    <table class="table table-modern table-hover" id="table1">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center"><input type="checkbox" id="checkAll" class="form-check-input"></th>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Ket</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data_absensi as $row): ?>
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="ids[]" value="<?= $row['id'] ?? ('new_' . $row['user_id'] . '_' . $row['tanggal']) ?>" class="form-check-input check-item">
                                    <!-- Jika ID null (belum absen), kirim tanda 'new_USERID_TANGGAL' -->
                                </td>
                                <td><?= date('d/m/y', strtotime($row['tanggal'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= $row['nama_lengkap'] ?></div>
                                    <small class="text-muted"><?= isset($row['nisn']) ? $row['nisn'] : $row['nip'] ?></small>
                                </td>
                                <td>
                                    <?php 
                                        $status = $row['status'] ?? 'Alfa';
                                        $bgClass = 'status-alfa';
                                        if($status == 'Hadir') $bgClass = 'status-hadir';
                                        if($status == 'Sakit') $bgClass = 'status-sakit';
                                        if($status == 'Izin') $bgClass = 'status-izin';
                                        if($status == 'Terlambat') $bgClass = 'status-terlambat';
                                    ?>
                                    <span class="badge badge-status <?= $bgClass ?>"><?= $status ?></span>
                                </td>
                                <td><?= $row['jam_masuk'] ?? '-' ?></td>
                                <td><?= $row['jam_pulang'] ?? '-' ?></td>
                                <td class="small"><?= $row['keterangan'] ?? '-' ?></td>
                                <td class="text-center">
                                    <?php if(isset($row['id'])): ?>
                                        <a href="<?= base_url('admin/absensi/edit/' . $row['id']) ?>" class="btn btn-sm btn-light text-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Bulk Edit -->
<div class="modal fade" id="bulkEditModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Edit Massal Data Terpilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Ubah Status Menjadi:</label>
                    <select id="modal_status" class="form-select">
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                        <option value="Alfa">Alfa</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Jam Masuk (Opsional)</label>
                        <input type="time" id="modal_jam_masuk" class="form-control">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Jam Pulang (Opsional)</label>
                        <input type="time" id="modal_jam_pulang" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea id="modal_keterangan" class="form-control" rows="2" placeholder="Contoh: Kegiatan Luar Sekolah"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="submitBulkEdit()">Simpan Perubahan</button>
            </div>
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
        const modalEl = document.getElementById('bulkEditModal');
        if(modalEl) {
            document.body.appendChild(modalEl);
            myModal = new bootstrap.Modal(modalEl);
        }

        // Toggle Kelas
        toggleKelas();
    });

    function toggleKelas() {
        const type = document.getElementById('user_type').value;
        const wrapper = document.getElementById('wrapper_kelas');
        if(type === 'siswa') {
            wrapper.style.display = 'block';
        } else {
            wrapper.style.display = 'none';
        }
    }

    // Check All Checkbox
    const checkAll = document.getElementById('checkAll');
    if(checkAll){
        checkAll.addEventListener('change', function() {
            document.querySelectorAll('.check-item').forEach(c => c.checked = this.checked);
        });
    }

    function getCheckedCount() {
        return document.querySelectorAll('.check-item:checked').length;
    }

    function openBulkEdit() {
        if (getCheckedCount() === 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu data!', 'warning');
            return;
        }
        myModal.show();
    }

    function submitBulkEdit() {
        document.getElementById('bulk_action').value = 'update';
        document.getElementById('bulk_status_input').value = document.getElementById('modal_status').value;
        document.getElementById('bulk_jam_masuk_input').value = document.getElementById('modal_jam_masuk').value;
        document.getElementById('bulk_jam_pulang_input').value = document.getElementById('modal_jam_pulang').value;
        document.getElementById('bulk_keterangan_input').value = document.getElementById('modal_keterangan').value;
        
        document.getElementById('bulkForm').submit();
    }

    function bulkDelete() {
        if (getCheckedCount() === 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu data!', 'warning');
            return;
        }

        Swal.fire({
            title: 'Hapus Data Terpilih?',
            text: "Data absensi akan di-reset (menjadi tidak ada/Alfa).",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('bulk_action').value = 'delete';
                document.getElementById('bulkForm').submit();
            }
        });
    }
</script>
<?= $this->endSection() ?>