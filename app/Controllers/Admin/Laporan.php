<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\SekolahModel;
use App\Models\KelasModel;
use App\Models\LiburNasionalModel;
use App\Models\GuruModel;
use App\Models\SiswaModel;
use App\Models\SettingHariModel;

class Laporan extends BaseController
{
    protected $absensiModel;
    protected $sekolahModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->sekolahModel = new SekolahModel();
        $this->kelasModel = new KelasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Pusat Laporan',
            'kelas' => $this->kelasModel->findAll()
        ];
        return view('admin/laporan/index', $data);
    }

    public function cetakGuruDetail()
    {
        return $this->processDetail('guru', 'admin/laporan/cetak_guru_detail');
    }

    public function cetakSiswaDetail()
    {
        return $this->processDetail('siswa', 'admin/laporan/cetak_siswa_detail');
    }

    public function cetakGuruRekap()
    {
        return $this->processRekap('guru', 'admin/laporan/cetak_guru_rekap');
    }

    public function cetakSiswaRekap()
    {
        return $this->processRekap('siswa', 'admin/laporan/cetak_siswa_rekap');
    }

    private function processDetail($type, $view)
    {
        $tglAwal = $this->request->getPost('tgl_awal');
        $tglAkhir = $this->request->getPost('tgl_akhir');
        $kelasId = $this->request->getPost('kelas_id');

        if (!$tglAwal || !$tglAkhir) {
            $tglAwal = date('Y-m-d');
            $tglAkhir = date('Y-m-d');
        }

        $infoKelas = '';
        if ($kelasId) {
            $kelasData = $this->kelasModel->find($kelasId);
            $infoKelas = $kelasData['nama_kelas'] ?? '';
        }

        $dataLaporan = $this->absensiModel->getLaporan($tglAwal, $tglAkhir, $type, $kelasId);
        $sekolah = $this->sekolahModel->first();

        $data = [
            'laporan' => $dataLaporan,
            'sekolah' => $sekolah,
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'info_kelas' => $infoKelas 
        ];

        return view($view, $data);
    }

    private function processRekap($type, $view)
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');
        $kelasId = $this->request->getPost('kelas_id');

        $liburModel = new LiburNasionalModel();
        $settingHariModel = new SettingHariModel();
        
        $hariData = $settingHariModel->findAll();
        $hariEfektif = [];
        foreach($hariData as $h) {
            $hariEfektif[$h['nama_hari']] = $h['tampilkan'];
        }

        $users = [];
        if ($type == 'guru') {
            $userModel = new GuruModel();
            $users = $userModel->orderBy('nama_guru', 'ASC')->findAll();
        } else {
            $userModel = new SiswaModel();
            if($kelasId) {
                $users = $userModel->where('kelas_id', $kelasId)->orderBy('nama_lengkap', 'ASC')->findAll();
            }
        }

        $db = \Config\Database::connect();
        $builder = $db->table('absensi');
        $builder->where('user_type', $type);
        $builder->where('MONTH(tanggal)', $bulan);
        $builder->where('YEAR(tanggal)', $tahun);
        $absenRaw = $builder->get()->getResultArray();

        $mapAbsen = [];
        foreach($absenRaw as $row) {
            $tgl = (int)date('j', strtotime($row['tanggal']));
            $mapAbsen[$row['user_id']][$tgl] = $row['status'];
        }

        $tglAwalBulan = "$tahun-$bulan-01";
        $tglAkhirBulan = date("Y-m-t", strtotime($tglAwalBulan));

        $liburData = $liburModel->where('tanggal_akhir >=', $tglAwalBulan)
                                ->where('tanggal_mulai <=', $tglAkhirBulan)
                                ->findAll();
        
        $listLiburNasional = [];
        foreach ($liburData as $l) {
            $start = strtotime($l['tanggal_mulai']);
            $end = strtotime($l['tanggal_akhir']);
            
            while ($start <= $end) {
                if (date('n', $start) == $bulan && date('Y', $start) == $tahun) {
                    $listLiburNasional[] = date('Y-m-d', $start);
                }
                $start = strtotime("+1 day", $start);
            }
        }

        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $sekolah = $this->sekolahModel->first();

        // FIX: Menggunakan variabel $infoKelas agar konsisten dengan view
        $infoKelas = 'Semua Kelas';
        if ($type == 'siswa' && $kelasId) {
            $kelas = $this->kelasModel->find($kelasId);
            $infoKelas = $kelas['nama_kelas'] ?? 'Semua Kelas';
        }

        $data = [
            'users' => $users,
            'map_absen' => $mapAbsen,
            'libur_nasional' => $listLiburNasional,
            'hari_efektif' => $hariEfektif,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'jumlah_hari' => $jumlahHari,
            'sekolah' => $sekolah,
            'info_kelas' => $infoKelas, // Updated Key
            'namaBulan' => [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']
        ];

        return view($view, $data);
    }
}