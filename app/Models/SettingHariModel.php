<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingHariModel extends Model
{
    protected $table            = 'setting_hari';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_hari',
        'tampilkan'
    ];

    protected $useTimestamps = false;
}