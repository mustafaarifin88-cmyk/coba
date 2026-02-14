<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\GuruModel;
use App\Models\SiswaModel;
use App\Models\TahunAjaranModel;

class Auth extends BaseController
{
    public function __construct()
    {
        helper(['theme']);
    }

    public function index()
    {
        if (session()->get('logged_in')) {
            return $this->redirectUser();
        }
        
        $taModel = new TahunAjaranModel();
        $data['tahun_ajaran'] = $taModel->orderBy('id', 'DESC')->findAll();
        
        return view('auth/login', $data);
    }

    public function process()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $tahunAjaranId = $this->request->getPost('tahun_ajaran_id');

        $taModel = new TahunAjaranModel();
        $selectedTA = $taModel->find($tahunAjaranId);
        if(!$selectedTA) {
             return redirect()->back()->with('error', 'Tahun ajaran tidak valid.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $this->setSession($user, $user['level'], $selectedTA);
                return $this->redirectUser();
            } else {
                return redirect()->back()->with('error', 'Password Salah');
            }
        }

        $guruModel = new GuruModel();
        $guru = $guruModel->where('username', $username)->first();

        if ($guru) {
            if ($guru['password'] && password_verify($password, $guru['password'])) {
                $userData = [
                    'id' => $guru['id'],
                    'username' => $guru['username'],
                    'nama_lengkap' => $guru['nama_guru'],
                    'foto' => $guru['foto'],
                    'level' => 'guru'
                ];
                $this->setSession($userData, 'guru', $selectedTA);
                return $this->redirectUser();
            } else {
                return redirect()->back()->with('error', 'Password Guru Salah');
            }
        }

        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('username', $username)->first();

        if ($siswa) {
            if ($siswa['password'] && password_verify($password, $siswa['password'])) {
                $userData = [
                    'id' => $siswa['id'],
                    'username' => $siswa['username'],
                    'nama_lengkap' => $siswa['nama_lengkap'],
                    'foto' => $siswa['foto'],
                    'level' => 'siswa'
                ];
                $this->setSession($userData, 'siswa', $selectedTA);
                return $this->redirectUser();
            } else {
                return redirect()->back()->with('error', 'Password Siswa Salah');
            }
        }

        return redirect()->back()->with('error', 'Username tidak ditemukan di sistem.');
    }

    private function setSession($user, $level, $ta) {
        session()->set([
            'username' => $user['username'],
            'nama'     => $user['nama_lengkap'],
            'level'    => $level,
            'foto'     => $user['foto'],
            'id'       => $user['id'],
            'logged_in'=> true,
            'tahun_ajaran_id' => $ta['id'],
            'tahun_ajaran_label' => $ta['tahun'] . ' - ' . $ta['semester']
        ]);
    }

    private function redirectUser() {
        $level = session()->get('level');
        if ($level == 'admin') {
            return redirect()->to('/admin/dashboard');
        } elseif ($level == 'petugas') {
            return redirect()->to('/petugas/dashboard');
        } elseif ($level == 'guru') {
            return redirect()->to('/guru/dashboard');
        } elseif ($level == 'siswa') {
            return redirect()->to('/siswa/dashboard');
        }
        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}