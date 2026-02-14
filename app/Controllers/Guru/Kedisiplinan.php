<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\PelanggaranSiswaModel;
use App\Models\PelanggaranMasterModel;
use App\Models\SiswaModel;
use App\Models\KelasModel;

class Kedisiplinan extends BaseController
{
    protected $pelanggaranSiswaModel;
    protected $pelanggaranMasterModel;
    protected $siswaModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->pelanggaranSiswaModel = new PelanggaranSiswaModel();
        $this->pelanggaranMasterModel = new PelanggaranMasterModel();
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        
        $dataPelanggaran = $this->pelanggaranSiswaModel->select('pelanggaran_siswa.*, siswa.nama_lengkap, kelas.nama_kelas, pelanggaran_master.nama_pelanggaran, pelanggaran_master.poin, pelanggaran_master.kategori')
            ->join('siswa', 'siswa.id = pelanggaran_siswa.siswa_id')
            ->join('kelas', 'kelas.id = siswa.kelas_id')
            ->join('pelanggaran_master', 'pelanggaran_master.id = pelanggaran_siswa.pelanggaran_id')
            ->where('guru_pelapor_id', $guruId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Catatan Kedisiplinan Siswa',
            'pelanggaran' => $dataPelanggaran
        ];

        return view('guru/kedisiplinan/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Input Pelanggaran Siswa',
            'kelas' => $this->kelasModel->findAll(),
            'master_pelanggaran' => $this->pelanggaranMasterModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('guru/kedisiplinan/form', $data);
    }

    public function getSiswa($kelasId)
    {
        $siswa = $this->siswaModel->where('kelas_id', $kelasId)->orderBy('nama_lengkap', 'ASC')->findAll();
        return $this->response->setJSON($siswa);
    }

    public function getPoin($id)
    {
        $data = $this->pelanggaranMasterModel->find($id);
        return $this->response->setJSON($data);
    }

    public function create()
    {
        if (!$this->validate([
            'siswa_id' => 'required',
            'pelanggaran_id' => 'required',
            'tanggal' => 'required|valid_date'
        ])) {
            return redirect()->back()->withInput();
        }

        $pelanggaranMaster = $this->pelanggaranMasterModel->find($this->request->getPost('pelanggaran_id'));
        
        $this->pelanggaranSiswaModel->save([
            'siswa_id' => $this->request->getPost('siswa_id'),
            'pelanggaran_id' => $this->request->getPost('pelanggaran_id'),
            'guru_pelapor_id' => session()->get('id'),
            'tanggal' => $this->request->getPost('tanggal'),
            'poin_saat_itu' => $pelanggaranMaster['poin'],
            'deskripsi' => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/guru/kedisiplinan')->with('success', 'Data pelanggaran berhasil disimpan.');
    }

    public function delete($id)
    {
        $data = $this->pelanggaranSiswaModel->find($id);
        if ($data && $data['guru_pelapor_id'] == session()->get('id')) {
            $this->pelanggaranSiswaModel->delete($id);
            return redirect()->to('/guru/kedisiplinan')->with('success', 'Data berhasil dihapus.');
        }
        return redirect()->to('/guru/kedisiplinan')->with('error', 'Gagal menghapus data.');
    }
}