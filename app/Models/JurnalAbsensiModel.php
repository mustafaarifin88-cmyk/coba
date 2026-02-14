<?php

namespace App\Models;

use CodeIgniter\Model;

class JurnalAbsensiModel extends Model
{
    protected $table = 'jurnal_absensi_siswa';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'jurnal_id',
        'siswa_id',
        'status',
        'keterangan'
    ];

    protected $useTimestamps = false;
}