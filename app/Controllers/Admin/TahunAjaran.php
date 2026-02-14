<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TahunAjaranModel;

class TahunAjaran extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new TahunAjaranModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Tahun Ajaran',
            'data' => $this->model->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/tahun_ajaran/index', $data);
    }

    public function create()
    {
        $this->model->save([
            'tahun' => $this->request->getPost('tahun'),
            'semester' => $this->request->getPost('semester'),
            'is_active' => 0
        ]);
        return redirect()->to('/admin/tahun-ajaran')->with('success', 'Data berhasil ditambahkan');
    }

    public function setActive($id)
    {
        $this->model->setActive($id);
        return redirect()->to('/admin/tahun-ajaran')->with('success', 'Tahun Ajaran Aktif Berhasil Diubah');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/tahun-ajaran')->with('success', 'Data dihapus');
    }
}