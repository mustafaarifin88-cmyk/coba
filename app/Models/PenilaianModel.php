<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table = 'penilaian';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'guru_id',
        'kelas_id',
        'mapel_id',
        'nama_penilaian',
        'jenis_penilaian',
        'tanggal',
        'keterangan'
    ];

    protected $useTimestamps = false;
}