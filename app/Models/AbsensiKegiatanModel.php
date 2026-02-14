<?php
namespace App\Models;

use CodeIgniter\Model;
use App\Models\LiburNasionalModel;
use App\Models\SettingHariModel;

class AbsensiKegiatanModel extends Model {
    protected $table = 'absensi_kegiatan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_type', 'user_id', 'kategori', 'kegiatan_id', 
        'nama_kegiatan', 'tanggal', 'jam_absen', 'status', 'lokasi_lat', 'lokasi_long'
    ];

    private function getHariIndo($date) {
        $hariInggris = date('l', strtotime($date));
        $map = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        return $map[$hariInggris];
    }

    public function getKoreksiData($tanggal, $kategori, $kegiatanId, $kelasId) {
        $db = \Config\Database::connect();

        $siswa = $db->table('siswa')
            ->select('id, nama_lengkap, nisn')
            ->where('kelas_id', $kelasId)
            ->orderBy('nama_lengkap', 'ASC')
            ->get()->getResultArray();

        $existing = $this->where('tanggal', $tanggal)
                         ->where('kategori', $kategori)
                         ->where('kegiatan_id', $kegiatanId)
                         ->where('user_type', 'siswa')
                         ->findAll();

        $map = [];
        foreach ($existing as $row) {
            $map[$row['user_id']] = $row;
        }

        $finalData = [];
        foreach ($siswa as $s) {
            if (isset($map[$s['id']])) {
                $row = $map[$s['id']];
                $row['nama_lengkap'] = $s['nama_lengkap'];
                $row['nisn'] = $s['nisn'];
                $finalData[] = $row;
            } else {
                $finalData[] = [
                    'id' => null,
                    'user_id' => $s['id'],
                    'nama_lengkap' => $s['nama_lengkap'],
                    'nisn' => $s['nisn'],
                    'status' => 'Alfa',
                    'jam_absen' => '-',
                    'tanggal' => $tanggal
                ];
            }
        }

        return $finalData;
    }

    public function getLaporan($tglAwal, $tglAkhir, $kategori, $kegiatanId = null) {
        $db = \Config\Database::connect();
        $liburModel = new LiburNasionalModel();
        $settingHariModel = new SettingHariModel();

        // 1. Ambil Setting Hari Libur Rutin
        $settings = $settingHariModel->findAll();
        $hariLiburRutin = [];
        foreach ($settings as $s) {
            if ($s['tampilkan'] == 0) { // Jika 0 berarti hari libur
                $hariLiburRutin[] = $s['nama_hari'];
            }
        }

        // 2. Ambil Semua Siswa
        $siswaList = $db->table('siswa')
            ->select('id, nama_lengkap, nisn')
            ->orderBy('nama_lengkap', 'ASC')
            ->get()->getResultArray();

        // 3. Ambil Daftar Kegiatan
        $sholatList = [];
        $ekskulList = [];

        if ($kategori == 'semua' || $kategori == 'sholat') {
            $builder = $db->table('kegiatan_sholat');
            if ($kegiatanId && $kategori == 'sholat') {
                $builder->where('id', $kegiatanId);
            }
            $sholatList = $builder->get()->getResultArray();
        }
        
        if ($kategori == 'semua' || $kategori == 'ekskul') {
            $builder = $db->table('kegiatan_ekskul');
            if ($kegiatanId && $kategori == 'ekskul') {
                $builder->where('id', $kegiatanId);
            }
            $ekskulList = $builder->get()->getResultArray();
        }

        // 4. Ambil Data Absensi yang SUDAH ADA
        $builder = $db->table($this->table);
        $builder->select('absensi_kegiatan.*, siswa.nama_lengkap as nama_siswa, siswa.nisn, guru.nama_guru, guru.nip');
        $builder->join('siswa', 'siswa.id = absensi_kegiatan.user_id AND absensi_kegiatan.user_type = "siswa"', 'left');
        $builder->join('guru', 'guru.id = absensi_kegiatan.user_id AND absensi_kegiatan.user_type = "guru"', 'left');
        $builder->where('absensi_kegiatan.tanggal >=', $tglAwal);
        $builder->where('absensi_kegiatan.tanggal <=', $tglAkhir);
        
        if ($kategori != 'semua') {
            $builder->where('absensi_kegiatan.kategori', $kategori);
        }
        if ($kegiatanId) {
            $builder->where('absensi_kegiatan.kegiatan_id', $kegiatanId);
        }
        $existingRaw = $builder->get()->getResultArray();

        // Mapping Data Existing
        $map = [];
        $finalData = [];

        foreach ($existingRaw as $row) {
            $map[$row['tanggal']][$row['kategori']][$row['kegiatan_id']][$row['user_type']][$row['user_id']] = true;
            $finalData[] = $row;
        }

        // 5. Generate ALFA OTOMATIS (Hanya pada hari efektif)
        $current = strtotime($tglAwal);
        $end = strtotime($tglAkhir);
        
        while ($current <= $end) {
            $ymd = date('Y-m-d', $current);
            $dayName = $this->getHariIndo($ymd);

            // LOGIKA UTAMA: Cek Libur Nasional ATAU Hari Libur Rutin
            $isLibur = $liburModel->isLibur($ymd) || in_array($dayName, $hariLiburRutin);

            if (!$isLibur) { // Hanya proses jika BUKAN hari libur
                
                // A. Sholat (Dianggap ada setiap hari efektif)
                foreach ($sholatList as $sholat) {
                    foreach ($siswaList as $s) {
                        if (!isset($map[$ymd]['sholat'][$sholat['id']]['siswa'][$s['id']])) {
                            $finalData[] = [
                                'id' => null,
                                'tanggal' => $ymd,
                                'jam_absen' => '-',
                                'user_type' => 'siswa',
                                'user_id' => $s['id'],
                                'nama_siswa' => $s['nama_lengkap'],
                                'nisn' => $s['nisn'],
                                'nama_guru' => null,
                                'nip' => null,
                                'kategori' => 'sholat',
                                'kegiatan_id' => $sholat['id'],
                                'nama_kegiatan' => $sholat['nama_sholat'],
                                'status' => 'Alfa',
                                'lokasi_lat' => '-',
                                'lokasi_long' => '-'
                            ];
                        }
                    }
                }

                // B. Ekskul (Hanya jika harinya sesuai dengan jadwal ekskul)
                foreach ($ekskulList as $ekskul) {
                    if ($ekskul['hari'] == $dayName) {
                        foreach ($siswaList as $s) {
                            if (!isset($map[$ymd]['ekskul'][$ekskul['id']]['siswa'][$s['id']])) {
                                $finalData[] = [
                                    'id' => null,
                                    'tanggal' => $ymd,
                                    'jam_absen' => '-',
                                    'user_type' => 'siswa',
                                    'user_id' => $s['id'],
                                    'nama_siswa' => $s['nama_lengkap'],
                                    'nisn' => $s['nisn'],
                                    'nama_guru' => null,
                                    'nip' => null,
                                    'kategori' => 'ekskul',
                                    'kegiatan_id' => $ekskul['id'],
                                    'nama_kegiatan' => $ekskul['nama_ekskul'],
                                    'status' => 'Alfa',
                                    'lokasi_lat' => '-',
                                    'lokasi_long' => '-'
                                ];
                            }
                        }
                    }
                }
            }
            $current = strtotime("+1 day", $current);
        }

        // 6. Sorting
        usort($finalData, function($a, $b) {
            if ($a['tanggal'] != $b['tanggal']) return $a['tanggal'] < $b['tanggal'] ? 1 : -1;
            if ($a['nama_kegiatan'] != $b['nama_kegiatan']) return strcmp($a['nama_kegiatan'], $b['nama_kegiatan']);
            $nameA = ($a['user_type'] == 'guru') ? ($a['nama_guru'] ?? '') : ($a['nama_siswa'] ?? '');
            $nameB = ($b['user_type'] == 'guru') ? ($b['nama_guru'] ?? '') : ($b['nama_siswa'] ?? '');
            return strcasecmp($nameA, $nameB);
        });

        return $finalData;
    }
}