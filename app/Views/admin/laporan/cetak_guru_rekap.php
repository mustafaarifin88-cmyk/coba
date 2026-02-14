<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Guru - <?= $namaBulan[(int)$bulan] ?> <?= $tahun ?></title>
    <link rel="icon" href="<?= base_url('assets/icon.ico') ?>" type="image/x-icon">
    <style>
        @page { size: landscape; margin: 5mm; }
        body { font-family: Arial, sans-serif; font-size: 10px; -webkit-print-color-adjust: exact; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 10px; position: relative; }
        .logo { position: absolute; left: 20px; top: 0; width: 60px; height: auto; }
        .school-name { font-size: 16px; font-weight: bold; text-transform: uppercase; margin: 0; }
        .school-address { font-size: 11px; margin: 2px 0 0; }
        .report-title { text-align: center; font-weight: bold; font-size: 12px; margin: 10px 0; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #444; padding: 3px; text-align: center; vertical-align: middle; }
        th { background-color: #f0f0f0; font-weight: bold; height: 30px; }
        
        .text-left { text-align: left !important; padding-left: 5px; }
        .col-nama { min-width: 150px; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        
        /* Warna Status */
        .bg-h { background-color: #d1e7dd; color: #0f5132; } /* Hijau Muda */
        .bg-s { background-color: #cff4fc; color: #055160; } /* Biru Muda */
        .bg-i { background-color: #fff3cd; color: #664d03; } /* Kuning Muda */
        .bg-a { background-color: #f8d7da; color: #842029; font-weight: bold; } /* Merah Muda */
        .bg-t { background-color: #ffe69c; color: #997404; } /* Oranye Muda (Terlambat) */
        
        /* Warna Libur */
        .bg-libur { background-color: #e9ecef; color: #adb5bd; }
        .diagonal-stripes {
            background-image: linear-gradient(45deg, #e9ecef 25%, #dee2e6 25%, #dee2e6 50%, #e9ecef 50%, #e9ecef 75%, #dee2e6 75%, #dee2e6 100%);
            background-size: 10px 10px;
        }

        .summary-box { margin-top: 10px; font-size: 10px; }
        
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="header">
        <?php if(!empty($sekolah['logo'])): ?>
            <img src="<?= base_url('uploads/logo/' . $sekolah['logo']) ?>" class="logo">
        <?php endif; ?>
        <h1 class="school-name"><?= $sekolah['nama_sekolah'] ?? 'NAMA SEKOLAH' ?></h1>
        <div class="school-address"><?= $sekolah['alamat_lengkap'] ?? 'Alamat Sekolah' ?></div>
    </div>

    <div class="report-title">
        REKAPITULASI ABSENSI GURU BULAN <?= strtoupper($namaBulan[(int)$bulan]) ?> <?= $tahun ?>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" width="3%">No</th>
                <th rowspan="2" class="col-nama">Nama Guru</th>
                <th colspan="<?= $jumlah_hari ?>">Tanggal</th>
                <th colspan="4" width="10%">Total</th>
            </tr>
            <tr>
                <?php for($d=1; $d<=$jumlah_hari; $d++): ?>
                    <th width="1.8%"><?= $d ?></th>
                <?php endfor; ?>
                <th width="2.5%" class="bg-h" title="Hadir">H</th>
                <th width="2.5%" class="bg-s" title="Sakit">S</th>
                <th width="2.5%" class="bg-i" title="Izin">I</th>
                <th width="2.5%" class="bg-a" title="Alfa">A</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            
            // Map Nama Hari Inggris ke Indonesia (untuk cek setting hari efektif)
            $mapHari = [
                'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
                'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
            ];

            foreach ($users as $user): 
                $h=0; $s=0; $i=0; $a=0;
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td class="text-left col-nama">
                    <strong><?= $user['nama_guru'] ?></strong><br>
                    <span style="font-size: 8px; color: #555;">NIP: <?= $user['nip'] ?? '-' ?></span>
                </td>
                
                <?php for($d=1; $d<=$jumlah_hari; $d++): 
                    $tgl = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                    $hariInggris = date('l', strtotime($tgl));
                    $hariIndo = $mapHari[$hariInggris];

                    // 1. Cek Libur Rutin (Berdasarkan Setting Hari)
                    // Jika tampilkan=0 berarti libur
                    $isLiburRutin = (isset($hari_efektif[$hariIndo]) && $hari_efektif[$hariIndo] == 0);

                    // 2. Cek Libur Nasional
                    $isLiburNasional = in_array($tgl, $libur_nasional);

                    // Ambil status dari database (jika ada)
                    $statusDB = $map_absen[$user['id']][$d] ?? null;
                    
                    $kode = '';
                    $class = '';

                    // LOGIKA PENENTUAN STATUS
                    if ($isLiburRutin || $isLiburNasional) {
                        // Jika Hari Libur
                        $class = 'bg-libur diagonal-stripes';
                    } else {
                        // Jika Hari Efektif
                        if ($statusDB) {
                            // Ada data di DB
                            if ($statusDB == 'Hadir' || $statusDB == 'Terlambat' || $statusDB == 'Cepat Pulang') {
                                $kode = 'H'; $class = 'bg-h'; $h++;
                            } elseif ($statusDB == 'Sakit') {
                                $kode = 'S'; $class = 'bg-s'; $s++;
                            } elseif ($statusDB == 'Izin') {
                                $kode = 'I'; $class = 'bg-i'; $i++;
                            } elseif ($statusDB == 'Alfa') {
                                $kode = 'A'; $class = 'bg-a'; $a++;
                            }
                        } else {
                            // Tidak ada data di DB = ALFA OTOMATIS
                            $kode = 'A'; $class = 'bg-a'; $a++;
                        }
                    }
                ?>
                    <td class="<?= $class ?>"><?= $kode ?></td>
                <?php endfor; ?>

                <!-- Total -->
                <td class="bg-h"><strong><?= $h ?></strong></td>
                <td class="bg-s"><strong><?= $s ?></strong></td>
                <td class="bg-i"><strong><?= $i ?></strong></td>
                <td class="bg-a"><strong><?= $a ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary-box">
        <strong>Keterangan:</strong><br>
        <span class="bg-h" style="padding: 0 5px; border:1px solid #ccc">H</span> : Hadir / Terlambat &nbsp;
        <span class="bg-s" style="padding: 0 5px; border:1px solid #ccc">S</span> : Sakit &nbsp;
        <span class="bg-i" style="padding: 0 5px; border:1px solid #ccc">I</span> : Izin &nbsp;
        <span class="bg-a" style="padding: 0 5px; border:1px solid #ccc">A</span> : Alfa (Tanpa Keterangan) &nbsp;
        <span class="bg-libur" style="padding: 0 5px; border:1px solid #ccc">&nbsp;&nbsp;</span> : Hari Libur
    </div>

    <div style="margin-top: 30px; float: right; width: 200px; text-align: center;">
        <p><?= $sekolah['kabupaten'] ?? 'Tempat' ?>, <?= date('d') ?> <?= $namaBulan[(int)date('m')] ?> <?= date('Y') ?></p>
        <p>Kepala Sekolah</p>
        <br><br><br>
        <p><b><?= $sekolah['kepala_sekolah'] ?? '....................' ?></b></p>
        <p>NIP. <?= $sekolah['nip_kepsek'] ?? '-' ?></p>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 500);
        }
    </script>
</body>
</html>