<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalPelajaranModel extends Model
{
    protected $table = 'jadwal_pelajaran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tahun_ajaran_id', 'kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai'];
    protected $returnType = 'array';

    // Dipakai untuk proses Scan Absensi
    public function getScheduleForScan($hari, $jam, $taId, $kelasId = null, $guruId = null)
    {
        $builder = $this->builder();
        $builder->select('jadwal_pelajaran.*, mapel.nama_mapel');
        $builder->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id');
        $builder->where('tahun_ajaran_id', $taId);
        $builder->where('hari', $hari);
        $builder->where('jam_mulai <=', $jam);
        $builder->where('jam_selesai >=', $jam);

        if ($kelasId) {
            $builder->where('kelas_id', $kelasId);
        }
        if ($guruId) {
            $builder->where('guru_id', $guruId);
        }

        return $builder->get()->getRowArray();
    }
    
    // Dipakai untuk menampilkan tabel di halaman Admin
    public function getJadwalFull()
    {
        return $this->select('jadwal_pelajaran.*, mapel.nama_mapel, guru.nama_guru, kelas.nama_kelas, tahun_ajaran.tahun, tahun_ajaran.semester')
                    ->join('mapel', 'mapel.id = jadwal_pelajaran.mapel_id')
                    ->join('guru', 'guru.id = jadwal_pelajaran.guru_id')
                    ->join('kelas', 'kelas.id = jadwal_pelajaran.kelas_id')
                    ->join('tahun_ajaran', 'tahun_ajaran.id = jadwal_pelajaran.tahun_ajaran_id')
                    ->orderBy('hari', 'ASC')
                    ->orderBy('jam_mulai', 'ASC')
                    ->findAll();
    }
}