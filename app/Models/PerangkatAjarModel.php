<?php

namespace App\Models;

use CodeIgniter\Model;

class PerangkatAjarModel extends Model
{
    protected $table = 'perangkat_ajar';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'guru_id',
        'jenis',
        'mapel_id',
        'kelas_id',
        'capaian_pembelajaran',
        'tujuan_pembelajaran',
        'alur_tujuan_pembelajaran',
        'pertemuan_ke',
        'alokasi_waktu',
        'materi_pokok',
        'judul',
        'petunjuk_penggunaan',
        'kegiatan_pembelajaran',
        'file_path'
    ];

    protected $useTimestamps = false;
}