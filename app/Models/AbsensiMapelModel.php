<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\LiburNasionalModel;

class AbsensiMapelModel extends Model
{
    protected $table = 'absensi_mapel';
    protected $primaryKey = 'id';
    protected $allowedFields = ['jadwal_id', 'user_id', 'user_type', 'tanggal', 'jam_absen', 'status', 'keterangan'];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    private function getHariIndo($date)
    {
        $hariInggris = date('l', strtotime($date));
        $map = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        return $map[$hariInggris] ?? '';
    }

    public function getKoreksiData($guruId, $tanggal, $kelasId, $mapelId)
    {
        $db = \Config\Database::connect();
        $hari = $this->getHariIndo($tanggal);

        $jadwal = $db->table('jadwal_pelajaran')
            ->select('id, jam_mulai, jam_selesai')
            ->where('guru_id', $guruId)
            ->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->where('hari', $hari)
            ->get()->getRowArray();

        if (!$jadwal) {
            return []; 
        }

        $siswaList = $db->table('siswa')
            ->select('id, nama_lengkap, nisn')
            ->where('kelas_id', $kelasId)
            ->orderBy('nama_lengkap', 'ASC')
            ->get()->getResultArray();

        $existingAbsen = $this->where('jadwal_id', $jadwal['id'])
                              ->where('tanggal', $tanggal)
                              ->findAll();
        
        $mapAbsen = [];
        foreach ($existingAbsen as $row) {
            $mapAbsen[$row['user_id']] = $row;
        }

        $finalData = [];
        foreach ($siswaList as $s) {
            $row = [
                'user_id' => $s['id'],
                'nama_lengkap' => $s['nama_lengkap'],
                'nisn' => $s['nisn'],
                'jadwal_id' => $jadwal['id'],
                'tanggal' => $tanggal
            ];

            if (isset($mapAbsen[$s['id']])) {
                $dbRow = $mapAbsen[$s['id']];
                $row['id'] = $dbRow['id'];
                $row['status'] = $dbRow['status'];
                $row['keterangan'] = $dbRow['keterangan'];
                $row['jam_absen'] = $dbRow['jam_absen'];
            } else {
                $row['id'] = null; 
                $row['status'] = 'Alfa';
                $row['keterangan'] = 'Tanpa Keterangan';
                $row['jam_absen'] = '-';
            }
            
            $finalData[] = $row;
        }

        return $finalData;
    }

    public function getLaporan($jenis, $id, $tglAwal, $tglAkhir)
    {
        $db = \Config\Database::connect();
        $liburModel = new LiburNasionalModel();

        $dates = [];
        $current = strtotime($tglAwal);
        $end = strtotime($tglAkhir);
        
        while ($current <= $end) {
            $ymd = date('Y-m-d', $current);
            if (!$liburModel->isLibur($ymd)) {
                $dates[] = [
                    'date' => $ymd,
                    'day' => $this->getHariIndo($ymd)
                ];
            }
            $current = strtotime("+1 day", $current);
        }

        $finalData = [];

        foreach ($dates as $d) {
            $tgl = $d['date'];
            $hari = $d['day'];

            $builder = $db->table('jadwal_pelajaran');
            $builder->select('jadwal_pelajaran.*, mapel.nama_mapel, kelas.nama_kelas, guru.nama_guru');
            $builder->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id');
            $builder->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id');
            $builder->join('guru', 'guru.id = jadwal_pelajaran.guru_id');
            $builder->where('jadwal_pelajaran.hari', $hari);

            if ($jenis == 'guru') {
                $builder->where('jadwal_pelajaran.guru_id', $id);
            } else {
                $builder->where('jadwal_pelajaran.kelas_id', $id);
            }

            $jadwalList = $builder->get()->getResultArray();

            foreach ($jadwalList as $jadwal) {
                $siswaList = $db->table('siswa')
                    ->where('kelas_id', $jadwal['kelas_id'])
                    ->orderBy('nama_lengkap', 'ASC')
                    ->get()->getResultArray();

                $existingAbsen = $this->where('jadwal_id', $jadwal['id'])
                                      ->where('tanggal', $tgl)
                                      ->findAll();
                
                $mapAbsen = [];
                foreach ($existingAbsen as $row) {
                    $mapAbsen[$row['user_id']] = $row;
                }

                foreach ($siswaList as $s) {
                    $row = [
                        'tanggal' => $tgl,
                        'hari' => $hari,
                        'nama_mapel' => $jadwal['nama_mapel'],
                        'nama_kelas' => $jadwal['nama_kelas'],
                        'nama_guru'  => $jadwal['nama_guru'],
                        'jam_mulai'  => $jadwal['jam_mulai'],
                        'jam_selesai'=> $jadwal['jam_selesai'],
                        'nama_lengkap' => $s['nama_lengkap'],
                        'nisn' => $s['nisn']
                    ];

                    if (isset($mapAbsen[$s['id']])) {
                        $dbRow = $mapAbsen[$s['id']];
                        $row['status'] = $dbRow['status'];
                        $row['keterangan'] = $dbRow['keterangan'];
                        $row['jam_absen'] = $dbRow['jam_absen'];
                    } else {
                        $row['status'] = 'Alfa';
                        $row['keterangan'] = 'Tanpa Keterangan';
                        $row['jam_absen'] = '-';
                    }
                    
                    $finalData[] = $row;
                }
            }
        }

        usort($finalData, function($a, $b) {
            if ($a['tanggal'] === $b['tanggal']) {
                if ($a['jam_mulai'] === $b['jam_mulai']) {
                    return strcmp($a['nama_lengkap'], $b['nama_lengkap']);
                }
                return strcmp($a['jam_mulai'], $b['jam_mulai']);
            }
            return strcmp($a['tanggal'], $b['tanggal']);
        });

        return $finalData;
    }
}