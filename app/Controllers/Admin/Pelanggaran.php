<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PelanggaranMasterModel;

class Pelanggaran extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PelanggaranMasterModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Master Data Pelanggaran',
            'pelanggaran' => $this->model->findAll()
        ];
        return view('admin/pelanggaran/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Pelanggaran',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/pelanggaran/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'nama_pelanggaran' => 'required',
            'poin' => 'required|integer',
            'kategori' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $this->model->save([
            'nama_pelanggaran' => $this->request->getPost('nama_pelanggaran'),
            'poin' => $this->request->getPost('poin'),
            'kategori' => $this->request->getPost('kategori')
        ]);

        return redirect()->to('/admin/pelanggaran')->with('success', 'Data pelanggaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Pelanggaran',
            'pelanggaran' => $this->model->find($id),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/pelanggaran/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'nama_pelanggaran' => 'required',
            'poin' => 'required|integer',
            'kategori' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $this->model->save([
            'id' => $id,
            'nama_pelanggaran' => $this->request->getPost('nama_pelanggaran'),
            'poin' => $this->request->getPost('poin'),
            'kategori' => $this->request->getPost('kategori')
        ]);

        return redirect()->to('/admin/pelanggaran')->with('success', 'Data pelanggaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/pelanggaran')->with('success', 'Data pelanggaran berhasil dihapus.');
    }
}