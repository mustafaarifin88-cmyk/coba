<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use App\Models\SiswaModel;
use App\Models\AbsensiModel;
use App\Models\TahunAjaranModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $guruModel = new GuruModel();
        $siswaModel = new SiswaModel();
        $absensiModel = new AbsensiModel();
        $taModel = new TahunAjaranModel();
        
        $tanggalHariIni = date('Y-m-d');

        $data = [
            'title' => 'Dashboard Admin',
            'total_guru' => $guruModel->countAllResults(),
            'total_siswa' => $siswaModel->countAllResults(),
            'tahun_ajaran' => $taModel->orderBy('id', 'DESC')->findAll(),
            
            'hadir_hari_ini' => $absensiModel->where('tanggal', $tanggalHariIni)
                                             ->where('status', 'Hadir')
                                             ->countAllResults(),
                                             
            'terlambat_hari_ini' => $absensiModel->where('tanggal', $tanggalHariIni)
                                                 ->where('status', 'Terlambat')
                                                 ->countAllResults(),
                                                 
            'cepat_pulang_hari_ini' => $absensiModel->where('tanggal', $tanggalHariIni)
                                                    ->where('status', 'Cepat Pulang')
                                                    ->countAllResults(),
                                                    
            'izin_sakit_hari_ini' => $absensiModel->where('tanggal', $tanggalHariIni)
                                                  ->groupStart()
                                                      ->where('status', 'Izin')
                                                      ->orWhere('status', 'Sakit')
                                                  ->groupEnd()
                                                  ->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }

    public function switchTahunAjaran()
    {
        $id = $this->request->getPost('tahun_ajaran_id');
        $taModel = new TahunAjaranModel();
        $ta = $taModel->find($id);

        if($ta) {
            session()->set([
                'tahun_ajaran_id' => $ta['id'],
                'tahun_ajaran_label' => $ta['tahun'] . ' - ' . $ta['semester']
            ]);
            return redirect()->to('/admin/dashboard')->with('success', 'Tahun Ajaran sesi berhasil diubah.');
        }

        return redirect()->to('/admin/dashboard')->with('error', 'Tahun Ajaran tidak valid.');
    }
}