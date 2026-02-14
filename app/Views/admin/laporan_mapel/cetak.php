<?php
// Helper Tanggal Indo
function tgl_indo_mapel($tanggal){
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi Mapel</title>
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
        
        .bg-hadir { background-color: #d1e7dd; color: #0f5132; padding: 2px 5px; border-radius: 3px; display:inline-block; }
        .bg-sakit { background-color: #cff4fc; color: #055160; padding: 2px 5px; border-radius: 3px; display:inline-block; }
        .bg-izin { background-color: #fff3cd; color: #664d03; padding: 2px 5px; border-radius: 3px; display:inline-block; }
        .bg-alfa { background-color: #f8d7da; color: #842029; padding: 2px 5px; border-radius: 3px; display:inline-block; font-weight: bold; }
        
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
        LAPORAN KEHADIRAN SISWA PER MATA PELAJARAN<br>
        <span style="font-size: 11px; font-weight: normal;">
            Periode: <?= tgl_indo_mapel($tgl_awal) ?> s/d <?= tgl_indo_mapel($tgl_akhir) ?>
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">Tanggal / Hari</th>
                <th width="20%">Mapel & Guru</th>
                <th width="25%">Nama Siswa</th>
                <th width="10%">Jam Pelajaran</th>
                <th width="10%">Status</th>
                <th width="15%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data_absen)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; font-style: italic;">
                        Tidak ada data absensi pada periode ini.
                    </td>
                </tr>
            <?php else: ?>
                <?php $i=1; foreach($data_absen as $row): ?>
                <tr>
                    <td style="text-align: center;"><?= $i++ ?></td>
                    <td style="text-align: center;">
                        <?= date('d/m/Y', strtotime($row['tanggal'])) ?><br>
                        <small><?= $row['hari'] ?></small>
                    </td>
                    <td>
                        <b><?= $row['nama_mapel'] ?></b><br>
                        <small><?= $row['nama_guru'] ?></small>
                    </td>
                    <td>
                        <?= $row['nama_lengkap'] ?><br>
                        <small>Kelas: <?= $row['nama_kelas'] ?></small>
                    </td>
                    <td style="text-align: center;">
                        <?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                    </td>
                    <td style="text-align: center;">
                        <?php
                            $st = $row['status'];
                            $cls = 'bg-hadir';
                            if($st == 'Sakit') $cls = 'bg-sakit';
                            if($st == 'Izin') $cls = 'bg-izin';
                            if($st == 'Alfa') $cls = 'bg-alfa';
                        ?>
                        <span class="<?= $cls ?>"><?= strtoupper($st) ?></span>
                    </td>
                    <td><?= $row['keterangan'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="signature">
        <p><?= $sekolah['kabupaten'] ?? 'Tempat' ?>, <?= tgl_indo_mapel(date('Y-m-d')) ?></p>
        <p>Kepala Sekolah</p>
        <div class="name"><?= $sekolah['kepala_sekolah'] ?? '....................' ?></div>
        <p>NIP. <?= $sekolah['nip_kepsek'] ?? '-' ?></p>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 500);
        }
    </script>
</body>
</html>