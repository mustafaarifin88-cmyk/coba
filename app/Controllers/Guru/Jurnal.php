<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\JurnalGuruModel;
use App\Models\JurnalAbsensiModel;
use App\Models\JadwalPelajaranModel;
use App\Models\SiswaModel;

class Jurnal extends BaseController
{
    protected $jurnalModel;
    protected $jurnalAbsensiModel;
    protected $jadwalModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->jurnalModel = new JurnalGuruModel();
        $this->jurnalAbsensiModel = new JurnalAbsensiModel();
        $this->jadwalModel = new JadwalPelajaranModel();
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        
        $dataJurnal = $this->jurnalModel->select('jurnal_guru.*, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = jurnal_guru.kelas_id')
            ->join('mapel', 'mapel.id = jurnal_guru.mapel_id')
            ->where('jurnal_guru.guru_id', $guruId)
            ->orderBy('jurnal_guru.tanggal', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Jurnal Mengajar',
            'jurnal' => $dataJurnal
        ];

        return view('guru/jurnal/index', $data);
    }

    public function new()
    {
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        $jadwal = $this->jadwalModel->select('jadwal_pelajaran.id, jadwal_pelajaran.hari, kelas.nama_kelas, mapel.nama_mapel, jadwal_pelajaran.kelas_id, jadwal_pelajaran.mapel_id')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->findAll();

        $data = [
            'title' => 'Buat Jurnal Baru',
            'jadwal' => $jadwal,
            'validation' => \Config\Services::validation()
        ];

        return view('guru/jurnal/form', $data);
    }

    public function getSiswa($kelasId)
    {
        $siswa = $this->siswaModel->where('kelas_id', $kelasId)->orderBy('nama_lengkap', 'ASC')->findAll();
        return $this->response->setJSON($siswa);
    }

    public function create()
    {
        if (!$this->validate([
            'jadwal_id' => 'required',
            'tanggal' => 'required|valid_date',
            'pertemuan_ke' => 'required|integer',
            'materi_pembelajaran' => 'required',
            'tujuan_pembelajaran' => 'required',
            'metode_model' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $jadwalId = $this->request->getPost('jadwal_id');
        $jadwal = $this->jadwalModel->find($jadwalId);

        if (!$jadwal) {
            return redirect()->back()->withInput()->with('error', 'Jadwal tidak valid');
        }

        $guruId = session()->get('id');

        $jurnalData = [
            'jadwal_id' => $jadwalId,
            'guru_id' => $guruId,
            'kelas_id' => $jadwal['kelas_id'],
            'mapel_id' => $jadwal['mapel_id'],
            'tanggal' => $this->request->getPost('tanggal'),
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
            'materi_pembelajaran' => $this->request->getPost('materi_pembelajaran'),
            'tujuan_pembelajaran' => $this->request->getPost('tujuan_pembelajaran'),
            'metode_model' => $this->request->getPost('metode_model'),
            'refleksi_guru' => $this->request->getPost('refleksi_guru'),
            'hasil_formatif' => $this->request->getPost('hasil_formatif'),
            'catatan_diferensiasi' => $this->request->getPost('catatan_diferensiasi'),
        ];

        $this->jurnalModel->save($jurnalData);
        $jurnalId = $this->jurnalModel->getInsertID();

        $absensiData = $this->request->getPost('absensi'); 
        $keteranganData = $this->request->getPost('keterangan');

        if ($absensiData) {
            $batchData = [];
            foreach ($absensiData as $siswaId => $status) {
                $batchData[] = [
                    'jurnal_id' => $jurnalId,
                    'siswa_id' => $siswaId,
                    'status' => $status,
                    'keterangan' => isset($keteranganData[$siswaId]) ? $keteranganData[$siswaId] : ''
                ];
            }
            if (!empty($batchData)) {
                $this->jurnalAbsensiModel->insertBatch($batchData);
            }
        }

        return redirect()->to('/guru/jurnal')->with('success', 'Jurnal berhasil disimpan.');
    }

    public function edit($id)
    {
        $jurnal = $this->jurnalModel->find($id);
        if (!$jurnal || $jurnal['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/jurnal')->with('error', 'Jurnal tidak ditemukan.');
        }

        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        $jadwal = $this->jadwalModel->select('jadwal_pelajaran.id, jadwal_pelajaran.hari, kelas.nama_kelas, mapel.nama_mapel')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->findAll();

        $absensi = $this->jurnalAbsensiModel->select('jurnal_absensi_siswa.*, siswa.nama_lengkap, siswa.nisn')
            ->join('siswa', 'siswa.id = jurnal_absensi_siswa.siswa_id')
            ->where('jurnal_id', $id)
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Edit Jurnal',
            'jurnal' => $jurnal,
            'jadwal' => $jadwal,
            'absensi' => $absensi,
            'validation' => \Config\Services::validation()
        ];

        return view('guru/jurnal/edit', $data);
    }

    public function update($id)
    {
        $jurnal = $this->jurnalModel->find($id);
        if (!$jurnal || $jurnal['guru_id'] != session()->get('id')) {
            return redirect()->to('/guru/jurnal')->with('error', 'Akses ditolak.');
        }

        if (!$this->validate([
            'tanggal' => 'required|valid_date',
            'pertemuan_ke' => 'required|integer',
            'materi_pembelajaran' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $updateData = [
            'id' => $id,
            'tanggal' => $this->request->getPost('tanggal'),
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
            'materi_pembelajaran' => $this->request->getPost('materi_pembelajaran'),
            'tujuan_pembelajaran' => $this->request->getPost('tujuan_pembelajaran'),
            'metode_model' => $this->request->getPost('metode_model'),
            'refleksi_guru' => $this->request->getPost('refleksi_guru'),
            'hasil_formatif' => $this->request->getPost('hasil_formatif'),
            'catatan_diferensiasi' => $this->request->getPost('catatan_diferensiasi'),
        ];

        $this->jurnalModel->save($updateData);

        $absensiData = $this->request->getPost('absensi'); 
        $keteranganData = $this->request->getPost('keterangan');

        if ($absensiData) {
            foreach ($absensiData as $absenId => $status) {
                $this->jurnalAbsensiModel->update($absenId, [
                    'status' => $status,
                    'keterangan' => isset($keteranganData[$absenId]) ? $keteranganData[$absenId] : ''
                ]);
            }
        }

        return redirect()->to('/guru/jurnal')->with('success', 'Jurnal berhasil diperbarui.');
    }

    public function delete($id)
    {
        $jurnal = $this->jurnalModel->find($id);
        if ($jurnal && $jurnal['guru_id'] == session()->get('id')) {
            $this->jurnalModel->delete($id);
            return redirect()->to('/guru/jurnal')->with('success', 'Jurnal dihapus.');
        }
        return redirect()->to('/guru/jurnal')->with('error', 'Gagal menghapus.');
    }
}