<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JadwalPelajaranModel;
use App\Models\TahunAjaranModel;
use App\Models\KelasModel;
use App\Models\MapelModel;
use App\Models\GuruModel;

class JadwalPelajaran extends BaseController
{
    public function index()
    {
        $model = new JadwalPelajaranModel();
        $taModel = new TahunAjaranModel();
        $kelasModel = new KelasModel();
        $mapelModel = new MapelModel();
        $guruModel = new GuruModel();

        $data = [
            'title' => 'Jadwal Pelajaran',
            'jadwal' => $model->getJadwalFull(),
            'tahun_ajaran' => $taModel->orderBy('id', 'DESC')->findAll(),
            'kelas' => $kelasModel->findAll(),
            'mapel' => $mapelModel->findAll(),
            'guru' => $guruModel->findAll()
        ];
        return view('admin/jadwal_pelajaran/index', $data);
    }

    public function save()
    {
        $model = new JadwalPelajaranModel();
        $model->save([
            'id' => $this->request->getPost('id'),
            'tahun_ajaran_id' => $this->request->getPost('tahun_ajaran_id'),
            'kelas_id' => $this->request->getPost('kelas_id'),
            'mapel_id' => $this->request->getPost('mapel_id'),
            'guru_id' => $this->request->getPost('guru_id'),
            'hari' => $this->request->getPost('hari'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
        ]);
        return redirect()->to('/admin/jadwal-pelajaran')->with('success', 'Jadwal berhasil disimpan');
    }

    public function delete($id)
    {
        $model = new JadwalPelajaranModel();
        $model->delete($id);
        return redirect()->to('/admin/jadwal-pelajaran')->with('success', 'Jadwal berhasil dihapus');
    }
}