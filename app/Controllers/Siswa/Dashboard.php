<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\PelanggaranSiswaModel;

class Dashboard extends BaseController
{
    protected $absensiModel;
    protected $pelanggaranModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->pelanggaranModel = new PelanggaranSiswaModel();
    }

    public function index()
    {
        $siswaId = session()->get('id');

        // Ambil Data Absensi Semester Ini / Bulan Ini
        // Kita ambil dari awal tahun sampai hari ini untuk statistik akurat
        $tglAwal = date('Y-01-01'); 
        $tglAkhir = date('Y-m-d');

        // Gunakan fungsi baru yang support Alfa Otomatis
        $dataAbsensi = $this->absensiModel->getAbsensiPerSiswa($siswaId, $tglAwal, $tglAkhir);

        // Hitung Statistik Manual dari Array
        $hadir = 0;
        $sakit = 0;
        $izin = 0;
        $alfa = 0;

        foreach ($dataAbsensi as $row) {
            if ($row['status'] == 'Hadir' || $row['status'] == 'Terlambat') {
                $hadir++;
            } elseif ($row['status'] == 'Sakit') {
                $sakit++;
            } elseif ($row['status'] == 'Izin') {
                $izin++;
            } elseif ($row['status'] == 'Alfa') {
                $alfa++;
            }
        }

        $totalPoin = $this->pelanggaranModel->selectSum('poin_saat_itu')
            ->where('siswa_id', $siswaId)
            ->get()->getRow()->poin_saat_itu;

        // Ambil 5 riwayat terakhir dari array yang sudah disort
        $riwayat = array_slice($dataAbsensi, 0, 5);

        $data = [
            'title' => 'Dashboard Siswa',
            'stat' => [
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alfa' => $alfa,
                'poin' => $totalPoin ?? 0
            ],
            'riwayat' => $riwayat
        ];

        return view('siswa/dashboard', $data);
    }
}