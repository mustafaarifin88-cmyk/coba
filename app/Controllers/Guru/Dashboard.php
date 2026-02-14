<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        $totalKelas = $db->table('jadwal_pelajaran')
            ->where('guru_id', $guruId)
            ->where('tahun_ajaran_id', $taId)
            ->groupBy('kelas_id')
            ->countAllResults();

        $totalJurnal = $db->table('jurnal_guru')
            ->where('guru_id', $guruId)
            ->countAllResults();

        $hariIni = $this->getHariIndo(date('Y-m-d'));
        
        $jadwalHariIni = $db->table('jadwal_pelajaran')
            ->select('jadwal_pelajaran.*, mapel.nama_mapel, kelas.nama_kelas, kelas.id as kelas_id_real')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->where('jadwal_pelajaran.hari', $hariIni)
            ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title' => 'Dashboard Guru',
            'total_kelas' => $totalKelas,
            'total_jurnal' => $totalJurnal,
            'jadwal_hari_ini' => $jadwalHariIni,
            'hari_ini' => $hariIni . ', ' . date('d M Y')
        ];

        return view('guru/dashboard', $data);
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