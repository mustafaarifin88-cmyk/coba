<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiKegiatanModel;
use App\Models\SekolahModel;
use App\Models\KegiatanSholatModel;
use App\Models\KegiatanEkskulModel;
use App\Models\SiswaModel;
use App\Models\KelasModel;

class LaporanKegiatan extends BaseController {
    protected $absenKegiatanModel;
    protected $sekolahModel;
    protected $sholatModel;
    protected $ekskulModel;
    protected $siswaModel;
    protected $kelasModel;

    public function __construct() {
        $this->absenKegiatanModel = new AbsensiKegiatanModel();
        $this->sekolahModel = new SekolahModel();
        $this->sholatModel = new KegiatanSholatModel();
        $this->ekskulModel = new KegiatanEkskulModel();
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
    }

    public function index() {
        $data = [
            'title' => 'Laporan Kegiatan Tambahan',
            'sholat' => $this->sholatModel->findAll(),
            'ekskul' => $this->ekskulModel->findAll()
        ];
        return view('admin/laporan_kegiatan/index', $data);
    }

    // HALAMAN FILTER KOREKSI (Tetap)
    public function koreksi() {
        $tanggal = $this->request->getGet('tanggal');
        $kategori = $this->request->getGet('kategori');
        $kegiatanId = $this->request->getGet('kegiatan_id');
        $kelasId = $this->request->getGet('kelas_id');

        $dataSiswa = [];
        $namaKegiatan = '-';

        if ($tanggal && $kategori && $kegiatanId && $kelasId) {
            if ($kategori == 'sholat') {
                $k = $this->sholatModel->find($kegiatanId);
                $namaKegiatan = $k['nama_sholat'] ?? '-';
            } else {
                $k = $this->ekskulModel->find($kegiatanId);
                $namaKegiatan = $k['nama_ekskul'] ?? '-';
            }

            $dataSiswa = $this->absenKegiatanModel->getKoreksiData($tanggal, $kategori, $kegiatanId, $kelasId);
        }

        $data = [
            'title' => 'Koreksi Kegiatan',
            'sholat' => $this->sholatModel->findAll(),
            'ekskul' => $this->ekskulModel->findAll(),
            'kelas' => $this->kelasModel->findAll(),
            'data_siswa' => $dataSiswa,
            'nama_kegiatan' => $namaKegiatan,
            'p_tanggal' => $tanggal,
            'p_kategori' => $kategori,
            'p_kegiatan_id' => $kegiatanId,
            'p_kelas_id' => $kelasId
        ];

        return view('admin/laporan_kegiatan/koreksi', $data);
    }

    // PROSES SIMPAN PERUBAHAN
    public function processKoreksi() {
        $status = $this->request->getPost('status');
        $tanggal = $this->request->getPost('tanggal');
        $kategori = $this->request->getPost('kategori');
        $kegiatanId = $this->request->getPost('kegiatan_id');
        $kelasId = $this->request->getPost('kelas_id');
        $namaKegiatan = $this->request->getPost('nama_kegiatan');

        if ($status) {
            foreach ($status as $userId => $sts) {
                $existing = $this->absenKegiatanModel->where('tanggal', $tanggal)
                    ->where('kategori', $kategori)
                    ->where('kegiatan_id', $kegiatanId)
                    ->where('user_id', $userId)
                    ->first();

                if ($existing) {
                    if ($existing['status'] != $sts) {
                        $this->absenKegiatanModel->update($existing['id'], ['status' => $sts]);
                    }
                } else {
                    $this->absenKegiatanModel->save([
                        'user_type' => 'siswa',
                        'user_id' => $userId,
                        'kategori' => $kategori,
                        'kegiatan_id' => $kegiatanId,
                        'nama_kegiatan' => $namaKegiatan,
                        'tanggal' => $tanggal,
                        'jam_absen' => date('H:i:s'),
                        'status' => $sts,
                        'lokasi_lat' => '-',
                        'lokasi_long' => '-'
                    ]);
                }
            }
        }

        return redirect()->to(base_url("admin/koreksi-kegiatan?tanggal=$tanggal&kategori=$kategori&kegiatan_id=$kegiatanId&kelas_id=$kelasId"))
                         ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    // PERBAIKAN FUNGSI CETAK (Menangkap Kegiatan ID)
    public function cetak() {
        $tglAwal = $this->request->getPost('tgl_awal') ?? date('Y-m-01');
        $tglAkhir = $this->request->getPost('tgl_akhir') ?? date('Y-m-d');
        $kategori = $this->request->getPost('kategori') ?? 'semua';
        $kegiatanId = $this->request->getPost('kegiatan_id'); // Baru

        // Ambil Data
        $laporan = $this->absenKegiatanModel->getLaporan($tglAwal, $tglAkhir, $kategori, $kegiatanId);
        $sekolah = $this->sekolahModel->first();

        $namaKegiatan = 'Semua Kegiatan';
        if($kategori == 'sholat' && $kegiatanId) {
            $k = $this->sholatModel->find($kegiatanId);
            $namaKegiatan = $k ? "Sholat " . $k['nama_sholat'] : 'Semua Sholat';
        } elseif($kategori == 'ekskul' && $kegiatanId) {
            $k = $this->ekskulModel->find($kegiatanId);
            $namaKegiatan = $k ? "Ekskul " . $k['nama_ekskul'] : 'Semua Ekskul';
        }

        $data = [
            'laporan' => $laporan,
            'sekolah' => $sekolah,
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'kategori' => $kategori,
            'nama_kegiatan' => $namaKegiatan
        ];

        return view('admin/laporan_kegiatan/cetak', $data);
    }
}