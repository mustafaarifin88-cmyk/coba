<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="page-heading"><h3>Laporan Sholat & Ekskul</h3></div>
<div class="page-content">
    <div class="card">
        <div class="card-header">Filter Laporan</div>
        <div class="card-body">
            <form action="<?= base_url('admin/laporan-kegiatan/cetak') ?>" method="post" target="_blank">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Kategori</label>
                        <select name="kategori" id="kategori_laporan" class="form-select" onchange="toggleFilterLaporan()" required>
                            <option value="semua">Semua Kegiatan</option>
                            <option value="sholat">Sholat</option>
                            <option value="ekskul">Ekstrakurikuler</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label>Nama Kegiatan</label>
                        <select name="kegiatan_id" id="kegiatan_id_laporan" class="form-select" disabled>
                            <option value="">-- Pilih Spesifik --</option>
                            <!-- Opsi akan diisi oleh JS -->
                        </select>
                        <small class="text-muted">*Opsional (Pilih spesifik jika perlu)</small>
                    </div>

                    <div class="col-md-3 mb-3"><label>Dari Tanggal</label><input type="date" name="tgl_awal" class="form-control" value="<?= date('Y-m-01') ?>" required></div>
                    <div class="col-md-3 mb-3"><label>Sampai Tanggal</label><input type="date" name="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-printer"></i> Cetak Laporan PDF</button>
            </form>
        </div>
    </div>
    
    <div class="mt-4">
        <h4>Menu Koreksi</h4>
        <a href="<?= base_url('admin/koreksi-kegiatan') ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Koreksi / Input Manual</a>
    </div>
</div>

<script>
    // Data Sholat dan Ekskul dari PHP ke JS
    const dataSholat = <?= json_encode($sholat) ?>;
    const dataEkskul = <?= json_encode($ekskul) ?>;

    function toggleFilterLaporan() {
        const kat = document.getElementById('kategori_laporan').value;
        const select = document.getElementById('kegiatan_id_laporan');
        
        select.innerHTML = '<option value="">-- Pilih Semua --</option>';
        select.disabled = true;

        if (kat === 'sholat') {
            select.disabled = false;
            dataSholat.forEach(s => {
                let opt = document.createElement('option');
                opt.value = s.id;
                opt.text = s.nama_sholat;
                select.add(opt);
            });
        } else if (kat === 'ekskul') {
            select.disabled = false;
            dataEkskul.forEach(e => {
                let opt = document.createElement('option');
                opt.value = e.id;
                opt.text = e.nama_ekskul;
                select.add(opt);
            });
        }
    }
</script>
<?= $this->endSection() ?>