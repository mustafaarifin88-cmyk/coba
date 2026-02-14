<?php

namespace App\Models;

use CodeIgniter\Model;

class PelanggaranSiswaModel extends Model
{
    protected $table = 'pelanggaran_siswa';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'siswa_id',
        'pelanggaran_id',
        'guru_pelapor_id',
        'tanggal',
        'poin_saat_itu',
        'deskripsi'
    ];

    protected $useTimestamps = false;
}