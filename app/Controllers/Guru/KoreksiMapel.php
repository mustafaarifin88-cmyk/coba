<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\AbsensiMapelModel;
use App\Models\JadwalPelajaranModel;
use App\Models\KelasModel;
use App\Models\MapelModel;

class KoreksiMapel extends BaseController
{
    protected $absensiMapelModel;
    protected $jadwalModel;
    protected $kelasModel;
    protected $mapelModel;

    public function __construct()
    {
        $this->absensiMapelModel = new AbsensiMapelModel();
        $this->jadwalModel = new JadwalPelajaranModel();
        $this->kelasModel = new KelasModel();
        $this->mapelModel = new MapelModel();
    }

    public function index()
    {
        $guruId = session()->get('id');
        $taId = session()->get('tahun_ajaran_id');

        // Ambil Kelas & Mapel yang diajar oleh Guru ini saja
        $kelas = $this->jadwalModel->select('kelas.id, kelas.nama_kelas')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->groupBy('kelas.id')
            ->findAll();

        $mapel = $this->jadwalModel->select('mapel.id, mapel.nama_mapel')
            ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
            ->where('jadwal_pelajaran.guru_id', $guruId)
            ->where('jadwal_pelajaran.tahun_ajaran_id', $taId)
            ->groupBy('mapel.id')
            ->findAll();

        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $kelasId = $this->request->getGet('kelas_id');
        $mapelId = $this->request->getGet('mapel_id');

        $dataSiswa = [];
        if ($tanggal && $kelasId && $mapelId) {
            $dataSiswa = $this->absensiMapelModel->getKoreksiData($guruId, $tanggal, $kelasId, $mapelId);
        }

        $data = [
            'title' => 'Koreksi Kehadiran Mapel',
            'kelas_list' => $kelas,
            'mapel_list' => $mapel,
            'data_siswa' => $dataSiswa,
            'filter' => [
                'tanggal' => $tanggal,
                'kelas_id' => $kelasId,
                'mapel_id' => $mapelId
            ]
        ];

        return view('guru/koreksi_mapel/index', $data);
    }

    public function process()
    {
        $statusData = $this->request->getPost('status'); // Array [user_id => status]
        $keteranganData = $this->request->getPost('keterangan'); // Array [user_id => ket]
        
        $tanggal = $this->request->getPost('tanggal');
        $kelasId = $this->request->getPost('kelas_id');
        $mapelId = $this->request->getPost('mapel_id');
        $jadwalId = $this->request->getPost('jadwal_id'); // Hidden input dari view

        if ($statusData && $jadwalId) {
            foreach ($statusData as $userId => $status) {
                
                // Cek apakah data sudah ada
                $existing = $this->absensiMapelModel->where('jadwal_id', $jadwalId)
                    ->where('tanggal', $tanggal)
                    ->where('user_id', $userId)
                    ->first();

                $ket = $keteranganData[$userId] ?? '';

                if ($existing) {
                    // Update jika status berubah atau keterangan berubah
                    if ($existing['status'] != $status || $existing['keterangan'] != $ket) {
                        $this->absensiMapelModel->update($existing['id'], [
                            'status' => $status,
                            'keterangan' => $ket
                        ]);
                    }
                } else {
                    // Insert baru (Jika Alfa diubah jadi Hadir/Sakit/Izin, atau tetap disimpan Alfa agar tercatat)
                    $this->absensiMapelModel->insert([
                        'jadwal_id' => $jadwalId,
                        'user_id' => $userId,
                        'user_type' => 'siswa',
                        'tanggal' => $tanggal,
                        'jam_absen' => date('H:i:s'),
                        'status' => $status,
                        'keterangan' => $ket
                    ]);
                }
            }
        }

        return redirect()->to(base_url("guru/koreksi-mapel?tanggal=$tanggal&kelas_id=$kelasId&mapel_id=$mapelId"))
                         ->with('success', 'Data kehadiran berhasil diperbarui.');
    }
}