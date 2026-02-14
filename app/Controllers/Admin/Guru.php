<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Guru extends BaseController
{
    protected $guruModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Guru',
            'guru'  => $this->guruModel->findAll()
        ];
        return view('admin/guru/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Guru',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/guru/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'nama_guru' => 'required',
            'jabatan'   => 'required',
            'no_wa'     => 'required',
            'username'  => 'is_unique[guru.username]',
            'foto'      => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->to('/admin/guru/new')->withInput();
        }

        $nip = $this->request->getPost('nip');
        $nama = $this->request->getPost('nama_guru');
        
        $qrString = $nip . '_' . time();
        $writer = new PngWriter();
        $qrCode = QrCode::create($qrString)->setSize(300)->setMargin(10);
        $result = $writer->write($qrCode);
        $namaQr = 'qr_guru_' . time() . '.png';
        $result->saveToFile(FCPATH . 'uploads/qr/' . $namaQr);

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = 'default.jpg';
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_guru', $namaFoto);
        }

        $password = $this->request->getPost('password');
        $hashPassword = $password ? password_hash($password, PASSWORD_DEFAULT) : null;

        $this->guruModel->save([
            'nip'        => $nip,
            'nama_guru'  => $nama,
            'jabatan'    => $this->request->getPost('jabatan'),
            'no_wa'      => $this->request->getPost('no_wa'),
            'username'   => $this->request->getPost('username'),
            'password'   => $hashPassword,
            'qr_code'    => $namaQr,
            'foto'       => $namaFoto
        ]);

        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guru = $this->guruModel->find($id);
        if (!$guru) {
            return redirect()->to('/admin/guru')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Guru',
            'guru'  => $guru,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/guru/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'nama_guru' => 'required',
            'jabatan'   => 'required',
            'no_wa'     => 'required',
            'username'  => "is_unique[guru.username,id,$id]",
            'foto'      => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput();
        }

        $guruLama = $this->guruModel->find($id);
        
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $guruLama['foto'];
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            if ($namaFoto != 'default.jpg' && file_exists('uploads/foto_guru/' . $namaFoto)) {
                unlink('uploads/foto_guru/' . $namaFoto);
            }
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_guru', $namaFoto);
        }

        $data = [
            'id'         => $id,
            'nip'        => $this->request->getPost('nip'),
            'nama_guru'  => $this->request->getPost('nama_guru'),
            'jabatan'    => $this->request->getPost('jabatan'),
            'no_wa'      => $this->request->getPost('no_wa'),
            'username'   => $this->request->getPost('username'),
            'foto'       => $namaFoto
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->guruModel->save($data);

        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function delete($id)
    {
        $guru = $this->guruModel->find($id);
        if ($guru) {
            if ($guru['foto'] != 'default.jpg' && file_exists('uploads/foto_guru/' . $guru['foto'])) {
                unlink('uploads/foto_guru/' . $guru['foto']);
            }
            if ($guru['qr_code'] && file_exists('uploads/qr/' . $guru['qr_code'])) {
                unlink('uploads/qr/' . $guru['qr_code']);
            }
            $this->guruModel->delete($id);
            return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil dihapus.');
        }
        return redirect()->to('/admin/guru')->with('error', 'Data tidak ditemukan.');
    }

    public function import()
    {
        $file = $this->request->getFile('file_excel');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            try {
                $spreadsheet = IOFactory::load($file->getTempName());
                $sheet = $spreadsheet->getActiveSheet();
                $data = $sheet->toArray();

                $jumlahSukses = 0;
                $batchData = [];

                foreach ($data as $key => $row) {
                    if ($key == 0) continue;

                    $nip      = $row[0];
                    $nama     = $row[1];
                    $jabatan = $row[2];
                    $wa       = $row[3];
                    $username = isset($row[4]) ? $row[4] : null; 
                    $password = isset($row[5]) ? password_hash((string)$row[5], PASSWORD_DEFAULT) : null;

                    if ($nama && $jabatan && $wa) {
                        $wa = preg_replace('/[^0-9]/', '', $wa);
                        if (substr($wa, 0, 1) == '0') $wa = '62' . substr($wa, 1);
                        if (empty($nip)) $nip = '-';

                        $batchData[] = [
                            'nip'        => $nip,
                            'nama_guru'  => $nama,
                            'jabatan'    => $jabatan,
                            'no_wa'      => $wa,
                            'username'   => $username,
                            'password'   => $password,
                            'qr_code'    => null,
                            'foto'       => 'default.jpg'
                        ];
                        $jumlahSukses++;
                    }
                }

                if (!empty($batchData)) {
                    $this->guruModel->ignore(true)->insertBatch($batchData);
                }

                return redirect()->to('/admin/guru')->with('success', "Import berhasil! $jumlahSukses data guru diproses.");

            } catch (\Exception $e) {
                return redirect()->to('/admin/guru')->with('error', 'Gagal membaca file: ' . $e->getMessage());
            }
        }
        return redirect()->to('/admin/guru')->with('error', 'Tidak ada file yang diupload.');
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'NIP');
        $sheet->setCellValue('B1', 'Nama Lengkap');
        $sheet->setCellValue('C1', 'Jabatan');
        $sheet->setCellValue('D1', 'No. WhatsApp');
        $sheet->setCellValue('E1', 'Username (Unik)');
        $sheet->setCellValue('F1', 'Password');

        // Contoh Data
        $sheet->setCellValue('A2', '198001012005011001');
        $sheet->setCellValue('B2', 'Budi Santoso, S.Pd');
        $sheet->setCellValue('C2', 'Guru Mapel');
        $sheet->setCellValue('D2', '08123456789');
        $sheet->setCellValue('E2', 'budi_guru');
        $sheet->setCellValue('F2', '123456');

        // Set Auto Width
        foreach(range('A','F') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_guru.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}