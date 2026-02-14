<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiMapelModel;
use App\Models\KelasModel;
use App\Models\GuruModel;
use App\Models\SekolahModel;

class LaporanMapel extends BaseController
{
    public function index()
    {
        $kelasModel = new KelasModel();
        $guruModel = new GuruModel();
        
        $data = [
            'title' => 'Laporan Absensi Mapel',
            'kelas' => $kelasModel->findAll(),
            'guru' => $guruModel->findAll()
        ];
        return view('admin/laporan_mapel/index', $data);
    }

    public function cetak()
    {
        $model = new AbsensiMapelModel();
        $sekolahModel = new SekolahModel(); 

        $jenis = $this->request->getPost('jenis');
        // Jika filter guru, ambil guru_id. Jika siswa, ambil kelas_id.
        $id = ($jenis == 'guru') ? $this->request->getPost('guru_id') : $this->request->getPost('kelas_id');
        $tglAwal = $this->request->getPost('tgl_awal');
        $tglAkhir = $this->request->getPost('tgl_akhir');

        // Validasi tanggal
        if(!$tglAwal || !$tglAkhir) {
            $tglAwal = date('Y-m-d');
            $tglAkhir = date('Y-m-d');
        }

        // Ambil data laporan (termasuk Alfa virtual)
        $dataLaporan = $model->getLaporan($jenis, $id, $tglAwal, $tglAkhir);
        $sekolah = $sekolahModel->first();

        $data = [
            'data_absen' => $dataLaporan,
            'jenis' => $jenis,
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'sekolah' => $sekolah 
        ];

        return view('admin/laporan_mapel/cetak', $data);
    }
}