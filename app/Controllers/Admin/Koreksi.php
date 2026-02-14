<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\KelasModel;

class Koreksi extends BaseController
{
    public function index()
    {
        $kelasModel = new KelasModel();
        $data = [
            'title' => 'Koreksi Kehadiran',
            'kelas' => $kelasModel->findAll(),
            'tampil_data' => false,
            'active_tab' => 'guru'
        ];
        return view('admin/koreksi/index', $data);
    }

    public function filter()
    {
        $absensiModel = new AbsensiModel();
        $kelasModel = new KelasModel();

        $userType = $this->request->getGet('user_type');
        $tglAwal = $this->request->getGet('tgl_awal');
        $tglAkhir = $this->request->getGet('tgl_akhir');
        $kelasId = $this->request->getGet('kelas_id');

        $dataLaporan = [];
        if ($userType && $tglAwal && $tglAkhir) {
            $dataLaporan = $absensiModel->getKoreksiData($tglAwal, $tglAkhir, $userType, $kelasId);
        }

        $data = [
            'title' => 'Koreksi Kehadiran',
            'kelas' => $kelasModel->findAll(),
            'data_absensi' => $dataLaporan,
            'tampil_data' => true
        ];
        
        $data['filter'] = [
            'user_type' => $userType,
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'kelas_id' => $kelasId
        ];

        return view('admin/koreksi/index', $data);
    }

    public function process()
    {
        $absensiModel = new AbsensiModel();
        
        $ids = $this->request->getPost('ids');
        $action = $this->request->getPost('action');
        
        $status = $this->request->getPost('bulk_status');
        $jamMasukInput = $this->request->getPost('bulk_jam_masuk');
        $jamPulangInput = $this->request->getPost('bulk_jam_pulang');
        $keterangan = $this->request->getPost('bulk_keterangan');
        
        $redirectUrl = $this->request->getPost('redirect_url');

        if (!$ids) {
            return redirect()->to($redirectUrl)->with('error', 'Tidak ada data yang dipilih.');
        }

        $countSuccess = 0;

        $urlComponents = parse_url($redirectUrl);
        parse_str($urlComponents['query'], $params);
        $userType = $params['user_type'] ?? 'siswa'; 

        foreach ($ids as $rawId) {
            if (strpos($rawId, 'new_') === 0) {
                if ($action == 'update') {
                    $parts = explode('_', $rawId);
                    $userId = $parts[1];
                    $tanggal = $parts[2];

                    $dataInsert = [
                        'user_id' => $userId,
                        'user_type' => $userType,
                        'tanggal' => $tanggal,
                        'status' => $status,
                        'keterangan' => $keterangan,
                        'lokasi_lat' => '-',
                        'lokasi_long' => '-'
                    ];

                    if ($status == 'Hadir' || $status == 'Terlambat') {
                        $dataInsert['jam_masuk'] = !empty($jamMasukInput) ? $jamMasukInput : '07:00:00';
                        $dataInsert['jam_pulang'] = !empty($jamPulangInput) ? $jamPulangInput : null;
                    }

                    $absensiModel->insert($dataInsert);
                    $countSuccess++;
                }
            } else {
                $id = $rawId;
                
                if ($action == 'delete') {
                    $absensiModel->delete($id);
                    $countSuccess++;
                } elseif ($action == 'update') {
                    $dataUpdate = [
                        'status' => $status,
                        'keterangan' => $keterangan
                    ];

                    if ($status == 'Hadir' || $status == 'Terlambat') {
                        if (!empty($jamMasukInput)) $dataUpdate['jam_masuk'] = $jamMasukInput;
                        if (!empty($jamPulangInput)) $dataUpdate['jam_pulang'] = $jamPulangInput;
                    } else {
                        $dataUpdate['jam_masuk'] = null;
                        $dataUpdate['jam_pulang'] = null;
                    }

                    $absensiModel->update($id, $dataUpdate);
                    $countSuccess++;
                }
            }
        }

        $msg = ($action == 'delete') ? "$countSuccess Data berhasil dihapus/direset." : "$countSuccess Data berhasil diperbarui.";
        return redirect()->to($redirectUrl)->with('success', $msg);
    }
}