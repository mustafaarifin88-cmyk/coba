<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\PerangkatAjarModel;
use App\Models\JadwalPelajaranModel;

class PerangkatAjar extends BaseController
{
    protected $model;
    protected $jadwalModel;

    public function __construct()
    {
        $this->model = new PerangkatAjarModel();
        $this->jadwalModel = new JadwalPelajaranModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        $data = [
            'title' => 'Perangkat Ajar',
            'perangkat' => $this->model->select('perangkat_ajar.*, mapel.nama_mapel, kelas.nama_kelas')
                ->join('mapel', 'mapel.id = perangkat_ajar.mapel_id')
                ->join('kelas', 'kelas.id = perangkat_ajar.kelas_id')
                ->where('guru_id', $guruId)
                ->orderBy('created_at', 'DESC')
                ->findAll()
        ];
        return view('guru/perangkat_ajar/index', $data);
    }

    public function new()
    {
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        $kelasMapel = $this->jadwalModel->select('jadwal_pelajaran.kelas_id, jadwal_pelajaran.mapel_id, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->groupBy(['jadwal_pelajaran.kelas_id', 'jadwal_pelajaran.mapel_id'])
            ->findAll();

        $data = [
            'title' => 'Upload Perangkat Ajar',
            'kelas_mapel' => $kelasMapel,
            'validation' => \Config\Services::validation()
        ];
        return view('guru/perangkat_ajar/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'jenis' => 'required',
            'kelas_mapel' => 'required',
            'file_upload' => 'uploaded[file_upload]|max_size[file_upload,5120]|ext_in[file_upload,pdf,doc,docx]'
        ])) {
            return redirect()->back()->withInput();
        }

        $km = explode('_', $this->request->getPost('kelas_mapel'));
        
        $file = $this->request->getFile('file_upload');
        $fileName = $file->getRandomName();
        $file->move('uploads/perangkat_ajar', $fileName);

        $this->model->save([
            'guru_id' => session()->get('id'),
            'jenis' => $this->request->getPost('jenis'),
            'kelas_id' => $km[0],
            'mapel_id' => $km[1],
            'capaian_pembelajaran' => $this->request->getPost('capaian_pembelajaran'),
            'tujuan_pembelajaran' => $this->request->getPost('tujuan_pembelajaran'),
            'alur_tujuan_pembelajaran' => $this->request->getPost('alur_tujuan_pembelajaran'),
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
            'alokasi_waktu' => $this->request->getPost('alokasi_waktu'),
            'materi_pokok' => $this->request->getPost('materi_pokok'),
            'judul' => $this->request->getPost('judul'),
            'petunjuk_penggunaan' => $this->request->getPost('petunjuk_penggunaan'),
            'kegiatan_pembelajaran' => $this->request->getPost('kegiatan_pembelajaran'),
            'file_path' => $fileName
        ]);

        return redirect()->to('/guru/perangkat-ajar')->with('success', 'Perangkat ajar berhasil diupload.');
    }

    public function edit($id)
    {
        $perangkat = $this->model->find($id);
        if (!$perangkat || $perangkat['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/perangkat-ajar')->with('error', 'Data tidak ditemukan.');
        }

        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        $kelasMapel = $this->jadwalModel->select('jadwal_pelajaran.kelas_id, jadwal_pelajaran.mapel_id, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->groupBy(['jadwal_pelajaran.kelas_id', 'jadwal_pelajaran.mapel_id'])
            ->findAll();

        $data = [
            'title' => 'Edit Perangkat Ajar',
            'perangkat' => $perangkat,
            'kelas_mapel' => $kelasMapel,
            'validation' => \Config\Services::validation()
        ];
        return view('guru/perangkat_ajar/form', $data);
    }

    public function update($id)
    {
        $perangkat = $this->model->find($id);
        if (!$perangkat || $perangkat['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/perangkat-ajar')->with('error', 'Akses ditolak.');
        }

        if (!$this->validate([
            'jenis' => 'required',
            'kelas_mapel' => 'required',
            'file_upload' => 'max_size[file_upload,5120]|ext_in[file_upload,pdf,doc,docx]'
        ])) {
            return redirect()->back()->withInput();
        }

        $km = explode('_', $this->request->getPost('kelas_mapel'));
        
        $data = [
            'id' => $id,
            'jenis' => $this->request->getPost('jenis'),
            'kelas_id' => $km[0],
            'mapel_id' => $km[1],
            'capaian_pembelajaran' => $this->request->getPost('capaian_pembelajaran'),
            'tujuan_pembelajaran' => $this->request->getPost('tujuan_pembelajaran'),
            'alur_tujuan_pembelajaran' => $this->request->getPost('alur_tujuan_pembelajaran'),
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
            'alokasi_waktu' => $this->request->getPost('alokasi_waktu'),
            'materi_pokok' => $this->request->getPost('materi_pokok'),
            'judul' => $this->request->getPost('judul'),
            'petunjuk_penggunaan' => $this->request->getPost('petunjuk_penggunaan'),
            'kegiatan_pembelajaran' => $this->request->getPost('kegiatan_pembelajaran'),
        ];

        $file = $this->request->getFile('file_upload');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($perangkat['file_path'] && file_exists('uploads/perangkat_ajar/' . $perangkat['file_path'])) {
                unlink('uploads/perangkat_ajar/' . $perangkat['file_path']);
            }
            $fileName = $file->getRandomName();
            $file->move('uploads/perangkat_ajar', $fileName);
            $data['file_path'] = $fileName;
        }

        $this->model->save($data);

        return redirect()->to('/guru/perangkat-ajar')->with('success', 'Perangkat ajar diperbarui.');
    }

    public function delete($id)
    {
        $perangkat = $this->model->find($id);
        if ($perangkat && $perangkat['guru_id'] == session()->get('id')) {
            if ($perangkat['file_path'] && file_exists('uploads/perangkat_ajar/' . $perangkat['file_path'])) {
                unlink('uploads/perangkat_ajar/' . $perangkat['file_path']);
            }
            $this->model->delete($id);
            return redirect()->to('/guru/perangkat-ajar')->with('success', 'Data dihapus.');
        }
        return redirect()->to('/guru/perangkat-ajar')->with('error', 'Gagal menghapus.');
    }

    public function download($id)
    {
        $perangkat = $this->model->find($id);
        if (!$perangkat || $perangkat['guru_id'] != session()->get('id')) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        
        return $this->response->download('uploads/perangkat_ajar/' . $perangkat['file_path'], null);
    }
}