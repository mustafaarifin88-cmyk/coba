<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Mata Pelajaran</h3>
                <p class="text-subtitle text-muted">Input Data Mata Pelajaran</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/mapel') ?>">Mata Pelajaran</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Mapel</h4>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/mapel/save') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= isset($mapel['id']) ? $mapel['id'] : '' ?>">
                
                <div class="form-group mb-3">
                    <label for="kode_mapel" class="form-label">Kode Mapel</label>
                    <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" value="<?= isset($mapel['kode_mapel']) ? $mapel['kode_mapel'] : '' ?>" placeholder="Contoh: MTK" required>
                </div>

                <div class="form-group mb-3">
                    <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
                    <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" value="<?= isset($mapel['nama_mapel']) ? $mapel['nama_mapel'] : '' ?>" placeholder="Contoh: Matematika" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="<?= base_url('admin/mapel') ?>" class="btn btn-light-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>