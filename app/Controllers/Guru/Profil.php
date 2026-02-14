<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\GuruModel;

class Profil extends BaseController
{
    protected $guruModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        $id = session()->get('id');
        $guru = $this->guruModel->find($id);

        $data = [
            'title' => 'Profil Saya',
            'user' => $guru,
            'validation' => \Config\Services::validation()
        ];

        return view('guru/profil', $data);
    }

    public function update()
    {
        $id = session()->get('id');
        $guru = $this->guruModel->find($id);

        if (!$this->validate([
            'nama_guru' => 'required',
            'username' => "required|is_unique[guru.username,id,$id]",
            'foto' => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput();
        }

        $data = [
            'id' => $id,
            'nama_guru' => $this->request->getPost('nama_guru'),
            'username' => $this->request->getPost('username'),
            'no_wa' => $this->request->getPost('no_wa')
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $oldFoto = $guru['foto'];
            if ($oldFoto != 'default.jpg' && file_exists('uploads/foto_guru/' . $oldFoto)) {
                unlink('uploads/foto_guru/' . $oldFoto);
            }
            
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_guru', $namaFoto);
            $data['foto'] = $namaFoto;
            
            session()->set('foto', $namaFoto);
        }

        $this->guruModel->save($data);

        session()->set('nama', $data['nama_guru']);
        session()->set('username', $data['username']);

        return redirect()->to('/guru/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}