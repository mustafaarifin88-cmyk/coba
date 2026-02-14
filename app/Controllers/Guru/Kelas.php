<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\SiswaModel;
use App\Models\AbsensiModel;

class Kelas extends BaseController
{
    public function index()
    {
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');
        
        $db = \Config\Database::connect();
        $kelas = $db->table('jadwal_pelajaran')
            ->select('kelas.id, kelas.nama_kelas, kelas.jurusan, count(jadwal_pelajaran.id) as total_jam')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->groupBy('kelas.id')
            ->get()->getResultArray();

        $data = [
            'title' => 'Data Kelas Ajar',
            'kelas' => $kelas
        ];

        return view('guru/kelas/index', $data);
    }

    public function detail($id)
    {
        $kelasModel = new KelasModel();
        $siswaModel = new SiswaModel();
        $absensiModel = new AbsensiModel();
        
        $kelas = $kelasModel->find($id);
        if (!$kelas) {
            return redirect()->to('/guru/dashboard')->with('error', 'Kelas tidak ditemukan');
        }

        $siswa = $siswaModel->where('kelas_id', $id)->findAll();
        
        $rekapSiswa = [];
        foreach ($siswa as $s) {
            $stats = $absensiModel->select('status, count(*) as jumlah')
                ->where('user_id', $s['id'])
                ->where('user_type', 'siswa')
                ->groupBy('status')
                ->findAll();
            
            $summary = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alfa' => 0, 'Terlambat' => 0];
            foreach ($stats as $st) {
                if (isset($summary[$st['status']])) {
                    $summary[$st['status']] = $st['jumlah'];
                }
            }
            
            // Gabungkan Hadir dan Terlambat sebagai kehadiran
            $totalHadir = $summary['Hadir'] + $summary['Terlambat'];
            
            $rekapSiswa[] = [
                'siswa' => $s,
                'hadir' => $totalHadir,
                'sakit' => $summary['Sakit'],
                'izin'  => $summary['Izin'],
                'alfa'  => $summary['Alfa']
            ];
        }

        $data = [
            'title' => 'Detail Siswa - ' . $kelas['nama_kelas'],
            'kelas' => $kelas,
            'siswa_data' => $rekapSiswa
        ];

        return view('guru/kelas/detail', $data);
    }
}