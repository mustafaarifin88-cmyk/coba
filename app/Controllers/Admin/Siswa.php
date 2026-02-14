<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\KelasModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation; // Import Validator

class Siswa extends BaseController
{
    protected $siswaModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Siswa',
            'siswa' => $this->siswaModel->getSiswaWithKelas()
        ];
        return view('admin/siswa/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Siswa',
            'kelas' => $this->kelasModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/siswa/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'nisn'          => 'required|is_unique[siswa.nisn]',
            'nama_lengkap'  => 'required',
            'kelas_id'      => 'required',
            'no_wa_ortu'    => 'required',
            'username'      => 'is_unique[siswa.username]',
            'foto'          => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->to('/admin/siswa/new')->withInput();
        }

        $nisn = $this->request->getPost('nisn');
        
        $qrString = $nisn; 
        $writer = new PngWriter();
        $qrCode = QrCode::create($qrString)->setSize(300)->setMargin(10);
        $result = $writer->write($qrCode);
        $namaQr = 'qr_siswa_' . $nisn . '.png';
        $result->saveToFile(FCPATH . 'uploads/qr/' . $namaQr);

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = 'default.jpg';
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_siswa', $namaFoto);
        }

        $password = $this->request->getPost('password');
        $hashPassword = $password ? password_hash($password, PASSWORD_DEFAULT) : null;

        $this->siswaModel->save([
            'nisn'          => $nisn,
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'kelas_id'      => $this->request->getPost('kelas_id'),
            'no_wa_ortu'    => $this->request->getPost('no_wa_ortu'),
            'username'      => $this->request->getPost('username'),
            'password'      => $hashPassword,
            'qr_code'       => $namaQr,
            'foto'          => $namaFoto
        ]);

        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = $this->siswaModel->find($id);
        if (!$siswa) return redirect()->to('/admin/siswa')->with('error', 'Siswa tidak ditemukan');

        $data = [
            'title' => 'Edit Siswa',
            'siswa' => $siswa,
            'kelas' => $this->kelasModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/siswa/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'nisn'          => "required|is_unique[siswa.nisn,id,$id]",
            'nama_lengkap'  => 'required',
            'kelas_id'      => 'required',
            'no_wa_ortu'    => 'required',
            'username'      => "is_unique[siswa.username,id,$id]",
            'foto'          => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput();
        }

        $siswaLama = $this->siswaModel->find($id);

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $siswaLama['foto'];
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            if ($namaFoto != 'default.jpg' && file_exists('uploads/foto_siswa/' . $namaFoto)) {
                unlink('uploads/foto_siswa/' . $namaFoto);
            }
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_siswa', $namaFoto);
        }

        $data = [
            'id'            => $id,
            'nisn'          => $this->request->getPost('nisn'),
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'kelas_id'      => $this->request->getPost('kelas_id'),
            'no_wa_ortu'    => $this->request->getPost('no_wa_ortu'),
            'username'      => $this->request->getPost('username'),
            'foto'          => $namaFoto
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->siswaModel->save($data);

        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $siswa = $this->siswaModel->find($id);
        if ($siswa) {
            if ($siswa['foto'] != 'default.jpg' && file_exists('uploads/foto_siswa/' . $siswa['foto'])) {
                unlink('uploads/foto_siswa/' . $siswa['foto']);
            }
            if ($siswa['qr_code'] && file_exists('uploads/qr/' . $siswa['qr_code'])) {
                unlink('uploads/qr/' . $siswa['qr_code']);
            }
            $this->siswaModel->delete($id);
            return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil dihapus.');
        }
        return redirect()->to('/admin/siswa')->with('error', 'Data tidak ditemukan.');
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

                // Ambil semua kelas untuk mapping Nama Kelas -> ID Kelas
                $allKelas = $this->kelasModel->findAll();
                $kelasMap = [];
                foreach ($allKelas as $k) {
                    // Simpan mapping nama kelas (lowercase) ke ID
                    $kelasMap[trim(strtolower($k['nama_kelas']))] = $k['id'];
                }

                foreach ($data as $key => $row) {
                    if ($key == 0) continue; // Skip Header

                    $nisn      = $row[0];
                    $nama      = $row[1];
                    $namaKelas = trim($row[2]); // Ambil Nama Kelas
                    $wa        = $row[3];
                    $username  = isset($row[4]) ? $row[4] : null;
                    $password  = isset($row[5]) ? password_hash((string)$row[5], PASSWORD_DEFAULT) : null;

                    // Cari ID Kelas berdasarkan Nama Kelas dari Excel
                    $kelasId = null;
                    if (isset($kelasMap[strtolower($namaKelas)])) {
                        $kelasId = $kelasMap[strtolower($namaKelas)];
                    }

                    if ($nisn && $nama && $kelasId) {
                        $wa = preg_replace('/[^0-9]/', '', $wa);
                        if (substr($wa, 0, 1) == '0') $wa = '62' . substr($wa, 1);

                        // Generate QR
                        $writer = new PngWriter();
                        $qrCode = QrCode::create($nisn)->setSize(300)->setMargin(10);
                        $result = $writer->write($qrCode);
                        $namaQr = 'qr_siswa_' . $nisn . '.png';
                        $result->saveToFile(FCPATH . 'uploads/qr/' . $namaQr);

                        $batchData[] = [
                            'nisn'          => $nisn,
                            'nama_lengkap'  => $nama,
                            'kelas_id'      => $kelasId, // Simpan ID
                            'no_wa_ortu'    => $wa,
                            'username'      => $username,
                            'password'      => $password,
                            'qr_code'       => $namaQr,
                            'foto'          => 'default.jpg'
                        ];
                        $jumlahSukses++;
                    }
                }

                if (!empty($batchData)) {
                    $this->siswaModel->ignore(true)->insertBatch($batchData);
                }

                return redirect()->to('/admin/siswa')->with('success', "Import berhasil! $jumlahSukses data siswa diproses.");

            } catch (\Exception $e) {
                return redirect()->to('/admin/siswa')->with('error', 'Gagal membaca file Excel: ' . $e->getMessage());
            }
        }

        return redirect()->to('/admin/siswa')->with('error', 'Tidak ada file yang diupload.');
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Siswa');

        // Header
        $headers = ['NISN', 'Nama Lengkap', 'Kelas', 'No. WhatsApp Ortu', 'Username (Unik)', 'Password'];
        foreach(range('A', 'F') as $index => $col) {
            $sheet->setCellValue($col . '1', $headers[$index]);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // --- MEMBUAT DROPDOWN KELAS DARI DATABASE ---
        
        // 1. Ambil data kelas dari database
        $kelasData = $this->kelasModel->findAll();
        
        if (count($kelasData) > 0) {
            // 2. Buat Sheet Baru (Hidden) untuk menyimpan daftar referensi kelas
            $refSheet = $spreadsheet->createSheet();
            $refSheet->setTitle('RefKelas');
            
            $rowCount = 1;
            foreach ($kelasData as $k) {
                $refSheet->setCellValue('A' . $rowCount, $k['nama_kelas']);
                $rowCount++;
            }

            // Sembunyikan sheet referensi agar user tidak bingung
            $spreadsheet->getSheetByName('RefKelas')->setSheetState(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::SHEETSTATE_HIDDEN);

            // 3. Tentukan Range Data Kelas (Misal: RefKelas!$A$1:$A$10)
            $lastRow = $rowCount - 1;
            $range = "'RefKelas'!\$A\$1:\$A\${$lastRow}";

            // 4. Pasang Data Validation (Dropdown) pada kolom C (Kelas) baris 2 s/d 1000
            for ($i = 2; $i <= 1000; $i++) {
                $validation = $sheet->getCell("C$i")->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setShowDropDown(true);
                $validation->setErrorTitle('Input Error');
                $validation->setError('Kelas tidak valid. Mohon pilih dari dropdown.');
                $validation->setPromptTitle('Pilih Kelas');
                $validation->setPrompt('Silakan pilih kelas dari daftar.');
                $validation->setFormula1($range);
            }
        }

        // Contoh Data Dummy
        $sheet->setCellValue('A2', '1234567890');
        $sheet->setCellValue('B2', 'Ahmad Siswa');
        if (count($kelasData) > 0) {
            $sheet->setCellValue('C2', $kelasData[0]['nama_kelas']); // Default pilih kelas pertama
        }
        $sheet->setCellValue('D2', '08123456789');
        $sheet->setCellValue('E2', 'ahmad123');
        $sheet->setCellValue('F2', '123456');

        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_siswa.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}