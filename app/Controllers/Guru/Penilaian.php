<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\PenilaianModel;
use App\Models\NilaiSiswaModel; // PERBAIKAN: Menggunakan NilaiSiswaModel
use App\Models\JadwalPelajaranModel;
use App\Models\SiswaModel;

class Penilaian extends BaseController
{
    protected $penilaianModel;
    protected $detailModel;
    protected $jadwalModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->penilaianModel = new PenilaianModel();
        $this->detailModel = new NilaiSiswaModel(); // PERBAIKAN: Instansiasi NilaiSiswaModel
        $this->jadwalModel = new JadwalPelajaranModel();
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        
        $penilaian = $this->penilaianModel->select('penilaian.*, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = penilaian.kelas_id')
            ->join('mapel', 'mapel.id = penilaian.mapel_id')
            ->where('penilaian.guru_id', $guruId)
            ->orderBy('penilaian.tanggal', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Data Penilaian',
            'penilaian' => $penilaian
        ];

        return view('guru/penilaian/index', $data);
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
            'title' => 'Buat Penilaian Baru',
            'kelas_mapel' => $kelasMapel,
            'validation' => \Config\Services::validation()
        ];

        return view('guru/penilaian/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'nama_penilaian' => 'required',
            'jenis_penilaian' => 'required',
            'tanggal' => 'required|valid_date',
            'kelas_mapel' => 'required' 
        ])) {
            return redirect()->back()->withInput();
        }

        $guruId = session()->get('id');
        
        $km = explode('_', $this->request->getPost('kelas_mapel'));
        $kelasId = $km[0];
        $mapelId = $km[1];

        $this->penilaianModel->save([
            'guru_id' => $guruId,
            'kelas_id' => $kelasId,
            'mapel_id' => $mapelId,
            'nama_penilaian' => $this->request->getPost('nama_penilaian'),
            'jenis_penilaian' => $this->request->getPost('jenis_penilaian'),
            'tanggal' => $this->request->getPost('tanggal'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        $insertId = $this->penilaianModel->getInsertID();

        return redirect()->to('/guru/penilaian/input/' . $insertId)->with('success', 'Data penilaian dibuat, silakan input nilai siswa.');
    }

    public function input($id)
    {
        $penilaian = $this->penilaianModel->select('penilaian.*, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = penilaian.kelas_id')
            ->join('mapel', 'mapel.id = penilaian.mapel_id')
            ->find($id);

        if (!$penilaian || $penilaian['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/penilaian')->with('error', 'Data tidak ditemukan atau akses ditolak.');
        }

        $siswa = $this->siswaModel->where('kelas_id', $penilaian['kelas_id'])
            ->orderBy('nama_lengkap', 'ASC')
            ->findAll();

        $existingGrades = $this->detailModel->where('penilaian_id', $id)->findAll();
        $nilaiMap = [];
        foreach ($existingGrades as $grade) {
            $nilaiMap[$grade['siswa_id']] = $grade['nilai'];
        }

        $data = [
            'title' => 'Input Nilai Siswa',
            'penilaian' => $penilaian,
            'siswa' => $siswa,
            'nilai_map' => $nilaiMap
        ];

        return view('guru/penilaian/input_nilai', $data);
    }

    public function saveGrades($id)
    {
        $penilaian = $this->penilaianModel->find($id);
        if (!$penilaian || $penilaian['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/penilaian')->with('error', 'Akses ditolak.');
        }

        $nilaiData = $this->request->getPost('nilai');
        
        if ($nilaiData) {
            foreach ($nilaiData as $siswaId => $nilai) {
                $existing = $this->detailModel->where('penilaian_id', $id)
                    ->where('siswa_id', $siswaId)
                    ->first();

                if ($existing) {
                    $this->detailModel->update($existing['id'], ['nilai' => $nilai]);
                } else {
                    $this->detailModel->insert([
                        'penilaian_id' => $id,
                        'siswa_id' => $siswaId,
                        'nilai' => $nilai
                    ]);
                }
            }
        }

        return redirect()->to('/guru/penilaian')->with('success', 'Nilai berhasil disimpan.');
    }

    public function edit($id)
    {
        $penilaian = $this->penilaianModel->find($id);
        if (!$penilaian || $penilaian['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/penilaian')->with('error', 'Data tidak ditemukan.');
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
            'title' => 'Edit Penilaian',
            'penilaian' => $penilaian,
            'kelas_mapel' => $kelasMapel,
            'validation' => \Config\Services::validation()
        ];

        return view('guru/penilaian/form', $data);
    }

    public function update($id)
    {
        $penilaian = $this->penilaianModel->find($id);
        if (!$penilaian || $penilaian['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/penilaian')->with('error', 'Akses ditolak.');
        }

        if (!$this->validate([
            'nama_penilaian' => 'required',
            'jenis_penilaian' => 'required',
            'tanggal' => 'required|valid_date'
        ])) {
            return redirect()->back()->withInput();
        }

        $km = explode('_', $this->request->getPost('kelas_mapel'));
        $kelasId = $km[0];
        $mapelId = $km[1];

        $this->penilaianModel->save([
            'id' => $id,
            'kelas_id' => $kelasId,
            'mapel_id' => $mapelId,
            'nama_penilaian' => $this->request->getPost('nama_penilaian'),
            'jenis_penilaian' => $this->request->getPost('jenis_penilaian'),
            'tanggal' => $this->request->getPost('tanggal'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/guru/penilaian')->with('success', 'Data penilaian diperbarui.');
    }

    public function delete($id)
    {
        $penilaian = $this->penilaianModel->find($id);
        if ($penilaian && $penilaian['guru_id'] == session()->get('id')) {
            $this->penilaianModel->delete($id);
            return redirect()->to('/guru/penilaian')->with('success', 'Data dihapus.');
        }
        return redirect()->to('/guru/penilaian')->with('error', 'Gagal menghapus.');
    }
}