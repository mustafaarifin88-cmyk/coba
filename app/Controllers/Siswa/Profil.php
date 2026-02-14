<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\SiswaModel;

class Profil extends BaseController
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $id = session()->get('id');
        $siswa = $this->siswaModel->find($id);

        $data = [
            'title' => 'Profil Saya',
            'user' => $siswa,
            'validation' => \Config\Services::validation()
        ];

        return view('siswa/profil', $data);
    }

    public function update()
    {
        $id = session()->get('id');
        $siswa = $this->siswaModel->find($id);

        if (!$this->validate([
            'nama_lengkap' => 'required',
            'username' => "required|is_unique[siswa.username,id,$id]",
            'foto' => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput();
        }

        $data = [
            'id' => $id,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username' => $this->request->getPost('username'),
            'no_wa_ortu' => $this->request->getPost('no_wa_ortu')
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $oldFoto = $siswa['foto'];
            if ($oldFoto != 'default.jpg' && file_exists('uploads/foto_siswa/' . $oldFoto)) {
                unlink('uploads/foto_siswa/' . $oldFoto);
            }
            
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_siswa', $namaFoto);
            $data['foto'] = $namaFoto;
            
            session()->set('foto', $namaFoto);
        }

        $this->siswaModel->save($data);

        session()->set('nama', $data['nama_lengkap']);
        session()->set('username', $data['username']);

        return redirect()->to('/siswa/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}