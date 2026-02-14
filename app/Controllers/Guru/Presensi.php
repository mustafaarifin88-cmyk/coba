<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\JadwalPelajaranModel;
use App\Models\SiswaModel;
use App\Models\AbsensiMapelModel;
use CodeIgniter\API\ResponseTrait;

class Presensi extends BaseController
{
    use ResponseTrait;

    protected $jadwalModel;
    protected $siswaModel;
    protected $absensiMapelModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalPelajaranModel();
        $this->siswaModel = new SiswaModel();
        $this->absensiMapelModel = new AbsensiMapelModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');
        
        $hariIni = $this->getHariIndo(date('Y-m-d'));

        $jadwal = $this->jadwalModel->select('jadwal_pelajaran.*, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->where('jadwal_pelajaran.hari', $hariIni)
            ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Presensi Harian',
            'jadwal' => $jadwal,
            'hari' => $hariIni . ', ' . date('d M Y')
        ];

        return view('guru/presensi/index', $data);
    }

    public function scan($jadwalId)
    {
        $guruId = session()->get('id');
        
        $jadwal = $this->jadwalModel->select('jadwal_pelajaran.*, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.id', $jadwalId)
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/guru/presensi')->with('error', 'Jadwal tidak ditemukan atau akses ditolak.');
        }

        $today = date('Y-m-d');
        $hadir = $this->absensiMapelModel->where('jadwal_id', $jadwalId)
            ->where('tanggal', $today)
            ->where('status', 'Hadir')
            ->countAllResults();

        $data = [
            'title' => 'Scan Barcode Siswa',
            'jadwal' => $jadwal,
            'total_hadir' => $hadir
        ];

        return view('guru/presensi/scan', $data);
    }

    public function processScan()
    {
        if (!$this->request->isAJAX()) {
            return $this->fail('Invalid Request');
        }

        $qrCode = $this->request->getPost('qr_code');
        $jadwalId = $this->request->getPost('jadwal_id');
        $today = date('Y-m-d');

        $siswa = $this->siswaModel->where('qr_code', $qrCode)
                                  ->orWhere('nisn', $qrCode)
                                  ->first();

        if (!$siswa) {
            return $this->fail(['message' => 'Data siswa tidak ditemukan.']);
        }

        $jadwal = $this->jadwalModel->find($jadwalId);
        if ($siswa['kelas_id'] != $jadwal['kelas_id']) {
            return $this->fail(['message' => 'Siswa ini bukan dari kelas yang sedang diajar.']);
        }

        $existing = $this->absensiMapelModel->where('jadwal_id', $jadwalId)
            ->where('user_id', $siswa['id'])
            ->where('tanggal', $today)
            ->first();

        if ($existing) {
            return $this->fail(['message' => 'Siswa ' . $siswa['nama_lengkap'] . ' sudah absen sebelumnya.']);
        }

        $this->absensiMapelModel->save([
            'jadwal_id' => $jadwalId,
            'user_id' => $siswa['id'],
            'user_type' => 'siswa',
            'tanggal' => $today,
            'jam_absen' => date('H:i:s'),
            'status' => 'Hadir',
            'keterangan' => 'Scan QR di Kelas'
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Berhasil! ' . $siswa['nama_lengkap'] . ' hadir.',
            'siswa' => $siswa
        ]);
    }

    private function getHariIndo($dateStr)
    {
        $hariInggris = date('l', strtotime($dateStr));
        $map = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        return $map[$hariInggris];
    }
}