<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MapelModel;

class Mapel extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MapelModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Mata Pelajaran',
            'data' => $this->model->findAll()
        ];
        return view('admin/mapel/index', $data);
    }

    public function save()
    {
        $this->model->save([
            'id' => $this->request->getPost('id'),
            'nama_mapel' => $this->request->getPost('nama_mapel'),
            'kode_mapel' => $this->request->getPost('kode_mapel'),
        ]);
        return redirect()->to('/admin/mapel')->with('success', 'Data Mapel Disimpan');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/mapel')->with('success', 'Data Dihapus');
    }
}