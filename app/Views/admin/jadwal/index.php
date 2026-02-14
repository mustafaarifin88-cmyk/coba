<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="page-heading">
    <h3>Jadwal Kegiatan Tambahan</h3>
    <p class="text-muted">Atur jadwal Sholat Berjamaah dan Ekstrakurikuler</p>
</div>

<div class="page-content">
    <?php if (session()->getFlashdata('success')) : ?>
        <script>Swal.fire('Berhasil', '<?= session()->getFlashdata('success') ?>', 'success')</script>
    <?php endif; ?>

    <div class="row">
        <!-- JADWAL SHOLAT -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="text-white mb-0"><i class="bi bi-clock-history me-2"></i> Jadwal Sholat</h5>
                    <button class="btn btn-sm btn-light text-primary fw-bold" onclick="showModal('modalSholat')">+ Tambah</button>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="bg-light"><tr><th>Nama</th><th>Waktu</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($sholat as $s): ?>
                            <tr>
                                <td><?= $s['nama_sholat'] ?></td>
                                <td><?= substr($s['jam_mulai'],0,5) ?> - <?= substr($s['jam_akhir'],0,5) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning me-1" onclick='editSholat(<?= json_encode($s) ?>)'><i class="bi bi-pencil"></i></button>
                                    <a href="<?= base_url('admin/jadwal/delete-sholat/'.$s['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- JADWAL EKSKUL -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="text-white mb-0"><i class="bi bi-activity me-2"></i> Jadwal Ekskul</h5>
                    <button class="btn btn-sm btn-light text-success fw-bold" onclick="showModal('modalEkskul')">+ Tambah</button>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="bg-light"><tr><th>Nama</th><th>Hari & Jam</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($ekskul as $e): ?>
                            <tr>
                                <td><?= $e['nama_ekskul'] ?></td>
                                <td>
                                    <span class="badge bg-light-secondary text-dark"><?= $e['hari'] ?></span><br>
                                    <small><?= substr($e['jam_mulai'],0,5) ?> - <?= substr($e['jam_akhir'],0,5) ?></small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning me-1" onclick='editEkskul(<?= json_encode($e) ?>)'><i class="bi bi-pencil"></i></button>
                                    <a href="<?= base_url('admin/jadwal/delete-ekskul/'.$e['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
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

<!-- Modal Tambah Sholat -->
<div class="modal fade" id="modalSholat" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="<?= base_url('admin/jadwal/save-sholat') ?>" method="post">
            <div class="modal-header"><h5 class="modal-title">Tambah Jadwal Sholat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label>Nama Sholat</label><input type="text" name="nama_sholat" class="form-control" required placeholder="Contoh: Zuhur"></div>
                <div class="row">
                    <div class="col-6"><label>Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
                    <div class="col-6"><label>Akhir</label><input type="time" name="jam_akhir" class="form-control" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

<!-- Modal Edit Sholat -->
<div class="modal fade" id="modalEditSholat" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="<?= base_url('admin/jadwal/save-sholat') ?>" method="post">
            <div class="modal-header"><h5 class="modal-title">Edit Jadwal Sholat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_sholat_id">
                <div class="mb-3"><label>Nama Sholat</label><input type="text" name="nama_sholat" id="edit_sholat_nama" class="form-control" required></div>
                <div class="row">
                    <div class="col-6"><label>Mulai</label><input type="time" name="jam_mulai" id="edit_sholat_mulai" class="form-control" required></div>
                    <div class="col-6"><label>Akhir</label><input type="time" name="jam_akhir" id="edit_sholat_akhir" class="form-control" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning">Update</button></div>
        </form>
    </div>
</div>

<!-- Modal Tambah Ekskul -->
<div class="modal fade" id="modalEkskul" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="<?= base_url('admin/jadwal/save-ekskul') ?>" method="post">
            <div class="modal-header"><h5 class="modal-title">Tambah Jadwal Ekskul</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label>Nama Ekskul</label><input type="text" name="nama_ekskul" class="form-control" required placeholder="Contoh: Pramuka"></div>
                <div class="mb-3">
                    <label>Hari</label>
                    <select name="hari" class="form-select" required>
                        <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                            <option value="<?= $h ?>"><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6"><label>Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
                    <div class="col-6"><label>Akhir</label><input type="time" name="jam_akhir" class="form-control" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
        </form>
    </div>
</div>

<!-- Modal Edit Ekskul -->
<div class="modal fade" id="modalEditEkskul" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="<?= base_url('admin/jadwal/update-ekskul') ?>" method="post">
            <div class="modal-header"><h5 class="modal-title">Edit Jadwal Ekskul</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_ekskul_id">
                <div class="mb-3"><label>Nama Ekskul</label><input type="text" name="nama_ekskul" id="edit_ekskul_nama" class="form-control" required></div>
                <div class="mb-3">
                    <label>Hari</label>
                    <select name="hari" id="edit_ekskul_hari" class="form-select" required>
                        <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                            <option value="<?= $h ?>"><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6"><label>Mulai</label><input type="time" name="jam_mulai" id="edit_ekskul_mulai" class="form-control" required></div>
                    <div class="col-6"><label>Akhir</label><input type="time" name="jam_akhir" id="edit_ekskul_akhir" class="form-control" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-success">Update</button></div>
        </form>
    </div>
</div>

<script>
    // PERBAIKAN: Pindahkan semua modal ke Body agar tidak tertutup backdrop
    document.addEventListener('DOMContentLoaded', function() {
        const modals = ['modalSholat', 'modalEditSholat', 'modalEkskul', 'modalEditEkskul'];
        modals.forEach(id => {
            const el = document.getElementById(id);
            if(el) document.body.appendChild(el);
        });
    });

    function showModal(id) {
        var myModal = new bootstrap.Modal(document.getElementById(id));
        myModal.show();
    }

    function editSholat(data) {
        document.getElementById('edit_sholat_id').value = data.id;
        document.getElementById('edit_sholat_nama').value = data.nama_sholat;
        document.getElementById('edit_sholat_mulai').value = data.jam_mulai;
        document.getElementById('edit_sholat_akhir').value = data.jam_akhir;
        showModal('modalEditSholat');
    }

    function editEkskul(data) {
        document.getElementById('edit_ekskul_id').value = data.id;
        document.getElementById('edit_ekskul_nama').value = data.nama_ekskul;
        document.getElementById('edit_ekskul_hari').value = data.hari;
        document.getElementById('edit_ekskul_mulai').value = data.jam_mulai;
        document.getElementById('edit_ekskul_akhir').value = data.jam_akhir;
        showModal('modalEditEkskul');
    }
</script>
<?= $this->endSection() ?>