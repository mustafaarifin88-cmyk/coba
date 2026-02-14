<?php

namespace App\Models;

use CodeIgniter\Model;

class JurnalGuruModel extends Model
{
    protected $table = 'jurnal_guru';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'jadwal_id',
        'guru_id',
        'kelas_id',
        'mapel_id',
        'tanggal',
        'pertemuan_ke',
        'materi_pembelajaran',
        'tujuan_pembelajaran',
        'metode_model',
        'refleksi_guru',
        'hasil_formatif',
        'catatan_diferensiasi'
    ];

    protected $useTimestamps = false;
}