<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\PelanggaranSiswaModel;

class Laporan extends BaseController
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
        
        $jenisLaporan = $this->request->getGet('jenis');
        $range = $this->request->getGet('range');
        $tglAwal = $this->request->getGet('tgl_awal');
        $tglAkhir = $this->request->getGet('tgl_akhir');

        if (!$tglAkhir) {
            $tglAkhir = date('Y-m-d');
        }
        if (!$tglAwal) {
            $tglAwal = date('Y-m-01');
        }

        if ($range) {
            $tglAkhir = date('Y-m-d');
            if ($range == '1_minggu') {
                $tglAwal = date('Y-m-d', strtotime('-1 week'));
            } elseif ($range == '1_bulan') {
                $tglAwal = date('Y-m-d', strtotime('-1 month'));
            } elseif ($range == '1_tahun') {
                $tglAwal = date('Y-m-d', strtotime('-1 year'));
            }
        }

        $dataLaporan = [];

        if ($jenisLaporan) {
            if ($jenisLaporan == 'absensi') {
                // GUNAKAN METHOD BARU yang ada logika ALFA OTOMATIS
                $dataLaporan = $this->absensiModel->getAbsensiPerSiswa($siswaId, $tglAwal, $tglAkhir);
            } elseif ($jenisLaporan == 'pelanggaran') {
                $dataLaporan = $this->pelanggaranModel->select('pelanggaran_siswa.*, pelanggaran_master.nama_pelanggaran, pelanggaran_master.poin, pelanggaran_master.kategori, guru.nama_guru')
                    ->join('pelanggaran_master', 'pelanggaran_master.id = pelanggaran_siswa.pelanggaran_id')
                    ->join('guru', 'guru.id = pelanggaran_siswa.guru_pelapor_id')
                    ->where('pelanggaran_siswa.siswa_id', $siswaId)
                    ->where('pelanggaran_siswa.tanggal >=', $tglAwal)
                    ->where('pelanggaran_siswa.tanggal <=', $tglAkhir)
                    ->orderBy('pelanggaran_siswa.tanggal', 'DESC')
                    ->findAll();
            }
        }

        $data = [
            'title' => 'Laporan Saya',
            'laporan' => $dataLaporan,
            'filter' => [
                'jenis' => $jenisLaporan,
                'range' => $range,
                'tgl_awal' => $tglAwal,
                'tgl_akhir' => $tglAkhir
            ]
        ];

        return view('siswa/laporan/index', $data);
    }
}