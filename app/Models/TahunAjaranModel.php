<?php

namespace App\Models;

use CodeIgniter\Model;

class TahunAjaranModel extends Model
{
    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tahun', 'semester', 'is_active'];
    protected $returnType = 'array';

    public function getActive()
    {
        return $this->where('is_active', 1)->first();
    }

    public function setActive($id)
    {
        $this->db->table($this->table)->update(['is_active' => 0]);
        return $this->update($id, ['is_active' => 1]);
    }
}