<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi Kegiatan</title>
    <link rel="icon" href="<?= base_url('assets/icon.ico') ?>" type="image/x-icon">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 10px; position: relative; }
        .logo { position: absolute; left: 0; top: 0; width: 70px; height: auto; }
        .school-name { font-size: 18px; font-weight: bold; text-transform: uppercase; margin: 0; }
        .school-address { font-size: 12px; margin: 5px 0 0; }
        
        .report-title { text-align: center; font-weight: bold; font-size: 14px; margin: 20px 0; text-transform: uppercase; text-decoration: underline; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; vertical-align: middle; }
        th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        
        .text-center { text-align: center; }
        
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; display: inline-block; }
        .badge-siswa { background-color: #e0f2f1; color: #00695c; }
        .badge-guru { background-color: #e3f2fd; color: #0d47a1; }
        
        .signature { margin-top: 40px; float: right; width: 200px; text-align: center; }
        .signature .name { font-weight: bold; text-decoration: underline; margin-top: 70px; }
    </style>
</head>
<body>
    <div class="header">
        <?php if(!empty($sekolah['logo'])): ?>
            <img src="<?= base_url('uploads/logo/' . $sekolah['logo']) ?>" class="logo">
        <?php endif; ?>
        <div class="school-name"><?= $sekolah['nama_sekolah'] ?? 'NAMA SEKOLAH' ?></div>
        <div class="school-address"><?= $sekolah['alamat_lengkap'] ?? 'Alamat Sekolah' ?></div>
    </div>

    <div class="report-title">
        LAPORAN KEGIATAN TAMBAHAN (SHOLAT & EKSKUL)<br>
        <span style="font-size: 11px; font-weight: normal;">
            Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)) ?>
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="25%">Nama</th>
                <th width="10%">Tipe User</th>
                <th width="25%">Kegiatan</th>
                <th width="10%">Jam</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($laporan)): ?>
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; font-style: italic;">
                        Tidak ada data kegiatan pada periode ini.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach($laporan as $key => $row): 
                    $nama = ($row['user_type'] == 'guru') ? $row['nama_guru'] : $row['nama_siswa'];
                    $nomor = ($row['user_type'] == 'guru') ? $row['nip'] : $row['nisn'];
                ?>
                <tr>
                    <td class="text-center"><?= $key + 1 ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td>
                        <strong><?= $nama ?></strong><br>
                        <small style="color: #666;"><?= $nomor ?></small>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-<?= $row['user_type'] ?>"><?= strtoupper($row['user_type']) ?></span>
                    </td>
                    <td>
                        <div style="font-weight: bold;"><?= $row['nama_kegiatan'] ?></div>
                        <small><?= ucfirst($row['kategori']) ?></small>
                    </td>
                    <td class="text-center"><?= date('H:i', strtotime($row['jam_absen'])) ?></td>
                    <td class="text-center"><?= $row['status'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="signature">
        <?php
            function tgl_indo_keg($tanggal) {
                $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                $pecahkan = explode('-', $tanggal);
                return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
            }
        ?>
        <p><?= $sekolah['kabupaten'] ?? 'Tempat' ?>, <?= tgl_indo_keg(date('Y-m-d')) ?></p>
        <p>Kepala Sekolah</p>
        <div class="name"><?= isset($sekolah['kepala_sekolah']) ? $sekolah['kepala_sekolah'] : '....................' ?></div>
        <p>NIP. <?= isset($sekolah['nip_kepsek']) ? $sekolah['nip_kepsek'] : '-' ?></p>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>