<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Laporan Absensi Mapel</h3>
                <p class="text-subtitle text-muted">Cetak Laporan Kehadiran Mata Pelajaran</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Laporan Mapel</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Filter Laporan</h4>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/laporan-mapel/cetak') ?>" method="post" target="_blank">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Laporan</label>
                        <select name="jenis" id="jenis" class="form-select" onchange="toggleFilter()" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="guru">Per Guru (Pengajar)</option>
                            <option value="siswa">Per Kelas (Siswa)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3 d-none" id="filter_guru">
                        <label class="form-label">Pilih Guru</label>
                        <select name="guru_id" class="form-select">
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach($guru as $g): ?>
                                <option value="<?= $g['id'] ?>"><?= $g['nama_guru'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3 d-none" id="filter_kelas">
                        <label class="form-label">Pilih Kelas</label>
                        <select name="kelas_id" class="form-select">
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="<?= date('Y-m-01') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleFilter() {
        const jenis = document.getElementById('jenis').value;
        const divGuru = document.getElementById('filter_guru');
        const divKelas = document.getElementById('filter_kelas');
        const selectGuru = document.querySelector('select[name="guru_id"]');
        const selectKelas = document.querySelector('select[name="kelas_id"]');

        if (jenis === 'guru') {
            divGuru.classList.remove('d-none');
            divKelas.classList.add('d-none');
            selectGuru.required = true;
            selectKelas.required = false;
        } else if (jenis === 'siswa') {
            divGuru.classList.add('d-none');
            divKelas.classList.remove('d-none');
            selectGuru.required = false;
            selectKelas.required = true;
        } else {
            divGuru.classList.add('d-none');
            divKelas.classList.add('d-none');
            selectGuru.required = false;
            selectKelas.required = false;
        }
    }
</script>
<?= $this->endSection() ?>