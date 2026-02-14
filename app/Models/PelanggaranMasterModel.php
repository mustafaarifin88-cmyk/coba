<?php

namespace App\Models;

use CodeIgniter\Model;

class PelanggaranMasterModel extends Model
{
    protected $table = 'pelanggaran_master';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'nama_pelanggaran',
        'poin',
        'kategori'
    ];

    protected $useTimestamps = false;
}