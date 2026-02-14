<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Detail Absensi Siswa</title>
    <link rel="icon" href="<?= base_url('assets/icon.ico') ?>" type="image/x-icon">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            color: #333;
            background: #fff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 210mm; 
            margin: 0 auto;
            background: white;
            padding: 20px;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 3px double #25396f;
            padding-bottom: 20px;
            margin-bottom: 30px;
            position: relative;
        }

        .logo-wrapper {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .logo {
            width: 80px;
            height: auto;
        }

        .school-info {
            text-align: center;
            flex-grow: 1;
            padding: 0 90px;
        }

        .school-name {
            font-size: 24px;
            font-weight: 800;
            text-transform: uppercase;
            color: #25396f;
            margin: 0;
            line-height: 1.2;
        }

        .school-address {
            font-size: 13px;
            margin-top: 5px;
            color: #666;
        }

        .report-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .report-title h2 {
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0;
            text-decoration: underline;
            color: #1e293b;
        }

        .report-title p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            vertical-align: middle;
        }

        th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center { text-align: center; }
        
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            display: inline-block;
        }

        .status-hadir { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-sakit { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .status-izin { background-color: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
        .status-alfa { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .status-terlambat { background-color: #ffedd5; color: #9a3412; border: 1px solid #fed7aa; }

        .signature-section {
            margin-top: 40px;
            float: right;
            width: 250px;
            text-align: center;
            font-size: 12px;
        }

        .signature-date { margin-bottom: 15px; }
        .signature-name { font-weight: 700; text-decoration: underline; margin-top: 70px; }
        .signature-nip { margin-top: 2px; }
        .text-muted-small { font-size: 10px; color: #64748b; display: block; margin-top: 2px; }

        @media print {
            body { background: none; padding: 0; }
            .container { width: 100%; max-width: none; padding: 0; box-shadow: none; }
            header { border-bottom: 2px solid #000; }
            .status { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <div class="logo-wrapper">
                <img src="<?= isset($sekolah['logo']) && !empty($sekolah['logo']) ? base_url('uploads/logo/' . $sekolah['logo']) : base_url('assets/compiled/png/logo_sekolah.png') ?>" alt="Logo" class="logo">
            </div>
            <div class="school-info">
                <h1 class="school-name"><?= isset($sekolah['nama_sekolah']) ? $sekolah['nama_sekolah'] : 'NAMA SEKOLAH BELUM DISET' ?></h1>
                <div class="school-address"><?= isset($sekolah['alamat_lengkap']) ? $sekolah['alamat_lengkap'] : 'Alamat Sekolah Belum Diset' ?></div>
            </div>
        </header>

        <div class="report-title">
            <h2>Laporan Detail Absensi Siswa</h2>
            <p>
                Kelas: <?= !empty($info_kelas) ? $info_kelas : 'Semua Kelas' ?> <br>
                Periode: <?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?>
            </p>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="35%">Nama Siswa / NISN</th>
                    <th width="15%">Tanggal</th>
                    <th width="10%" class="text-center">Masuk</th>
                    <th width="10%" class="text-center">Pulang</th>
                    <th width="10%" class="text-center">Status</th>
                    <th width="15%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($laporan)) : ?>
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 20px; color: #666; font-style: italic;">
                            Tidak ada data absensi pada periode ini.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($laporan as $row) : ?>
                    <?php 
                        $statusClass = 'status-' . strtolower(str_replace(' ', '-', $row['status']));
                        // Fallback key
                        $nisn = $row['nisn'] ?? ($row['nomor_induk'] ?? '-');
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <span style="font-weight:700"><?= esc($row['nama_lengkap']) ?></span>
                                <span class="text-muted-small">NISN: <?= esc($nisn) ?></span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                            <td class="text-center"><?= $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?></td>
                            <td class="text-center"><?= $row['jam_pulang'] ? date('H:i', strtotime($row['jam_pulang'])) : '-' ?></td>
                            <td class="text-center">
                                <span class="status <?= $statusClass ?>">
                                    <?= strtoupper($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= !empty($row['keterangan']) ? esc($row['keterangan']) : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php
            function tgl_indo_siswa($tanggal) {
                $bulan = [
                    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                $pecahkan = explode('-', $tanggal);
                return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
            }
            $tglSekarang = date('Y-m-d');
        ?>

        <div class="signature-section">
            <div class="signature-date">
                <?= isset($sekolah['kabupaten']) ? $sekolah['kabupaten'] : 'Tempat' ?>, <?= tgl_indo_siswa($tglSekarang) ?>
            </div>
            <div class="signature-title">Kepala Sekolah</div>
            <br><br><br>
            <div class="signature-name"><?= isset($sekolah['kepala_sekolah']) ? $sekolah['kepala_sekolah'] : '( ........................... )' ?></div>
            <div class="signature-nip">NIP. <?= isset($sekolah['nip_kepsek']) ? $sekolah['nip_kepsek'] : '-' ?></div>
        </div>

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