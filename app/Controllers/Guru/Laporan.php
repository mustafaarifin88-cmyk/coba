<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\SiswaModel;
use App\Models\PelanggaranSiswaModel;
use App\Models\AbsensiModel; // Harian
use App\Models\AbsensiMapelModel; // Tambahkan ini
use App\Models\JadwalPelajaranModel;

class Laporan extends BaseController
{
    protected $kelasModel;
    protected $siswaModel;
    protected $pelanggaranModel;
    protected $absensiModel;
    protected $absensiMapelModel; // Tambahkan ini
    protected $jadwalModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
        $this->siswaModel = new SiswaModel();
        $this->pelanggaranModel = new PelanggaranSiswaModel();
        $this->absensiModel = new AbsensiModel();
        $this->absensiMapelModel = new AbsensiMapelModel(); // Init
        $this->jadwalModel = new JadwalPelajaranModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        $kelas = $this->jadwalModel->select('kelas.id, kelas.nama_kelas')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->groupBy('kelas.id')
            ->findAll();

        $jenisLaporan = $this->request->getGet('jenis');
        $kelasId = $this->request->getGet('kelas_id');
        $range = $this->request->getGet('range');
        $tglAwal = $this->request->getGet('tgl_awal');
        $tglAkhir = $this->request->getGet('tgl_akhir');

        // Logic Range Tanggal
        if ($range) {
            $tglAkhir = date('Y-m-d');
            if ($range == '1_minggu') $tglAwal = date('Y-m-d', strtotime('-1 week'));
            elseif ($range == '1_bulan') $tglAwal = date('Y-m-d', strtotime('-1 month'));
            elseif ($range == '1_tahun') $tglAwal = date('Y-m-d', strtotime('-1 year'));
        }

        $dataLaporan = [];

        if ($jenisLaporan && $kelasId && $tglAwal && $tglAkhir) {
            if ($jenisLaporan == 'kedisiplinan') {
                $dataLaporan = $this->pelanggaranModel->select('pelanggaran_siswa.*, siswa.nama_lengkap, siswa.nisn, pelanggaran_master.nama_pelanggaran, pelanggaran_master.poin, pelanggaran_master.kategori')
                    ->join('siswa', 'siswa.id = pelanggaran_siswa.siswa_id')
                    ->join('pelanggaran_master', 'pelanggaran_master.id = pelanggaran_siswa.pelanggaran_id')
                    ->where('siswa.kelas_id', $kelasId)
                    ->where('pelanggaran_siswa.tanggal >=', $tglAwal)
                    ->where('pelanggaran_siswa.tanggal <=', $tglAkhir)
                    ->orderBy('pelanggaran_siswa.tanggal', 'DESC')
                    ->findAll();

            } elseif ($jenisLaporan == 'absensi') {
                // Gunakan Model Mapel untuk mendapatkan data Auto Alfa
                // Parameter: 'siswa' (jenis), kelasId (id), tglAwal, tglAkhir
                // Namun AbsensiMapelModel->getLaporan didesain untuk admin (semua mapel).
                // Untuk Guru, kita perlu filter jadwal guru itu saja jika diinginkan, 
                // tapi biasanya laporan kelas menampilkan semua mapel atau mapel guru saja?
                // Asumsi: Guru ingin melihat absensi MAPEL DIA di kelas tersebut.
                
                // Kita gunakan method getLaporan di AbsensiMapelModel dengan jenis 'guru' dan ID guru,
                // tapi difilter lagi nanti di view/query agar hanya kelas yang dipilih.
                // ATAU lebih baik kita modifikasi AbsensiMapelModel agar support filter kelas AND guru.
                
                // Agar simpel dan sesuai request "Auto Alfa", kita pakai getLaporan dengan jenis 'siswa' (per kelas)
                // Tapi ini akan menampilkan semua mapel di kelas itu. 
                // Jika ingin spesifik mapel guru, harus difilter.
                
                // Mari gunakan getLaporan Siswa (Per Kelas) agar Wali Kelas/Guru bisa lihat utuh
                $dataLaporan = $this->absensiMapelModel->getLaporan('siswa', $kelasId, $tglAwal, $tglAkhir);
                
                // Filter ulang di PHP agar hanya menampilkan Mapel yang diajar Guru ini (Opsional, tergantung kebutuhan)
                // Jika Guru ingin lihat semua mapel di kelas itu (sebagai wali kelas), biarkan saja.
                // Jika Guru hanya ingin lihat mapelnya, uncomment bawah ini:
                /*
                $dataLaporan = array_filter($dataLaporan, function($row) use ($guruId) {
                    // Cek nama guru atau ID jika tersedia di array
                    // Karena array finalData tidak bawa ID Guru, kita skip filter ini dulu
                    return true;
                });
                */
            }
        }

        $data = [
            'title' => 'Laporan Guru',
            'kelas' => $kelas,
            'laporan' => $dataLaporan,
            'filter' => [
                'jenis' => $jenisLaporan,
                'kelas_id' => $kelasId,
                'range' => $range,
                'tgl_awal' => $tglAwal,
                'tgl_akhir' => $tglAkhir
            ]
        ];

        return view('guru/laporan/index', $data);
    }
}