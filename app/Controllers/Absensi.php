<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\GuruModel;
use App\Models\SiswaModel;
use App\Models\SettingGpsModel;
use App\Models\SettingJamModel;
use App\Models\SettingWhatsappModel;
use App\Models\JadwalPelajaranModel;
use App\Models\AbsensiMapelModel;
use App\Models\KegiatanSholatModel;
use App\Models\KegiatanEkskulModel;
use App\Models\AbsensiKegiatanModel;
use CodeIgniter\API\ResponseTrait;

class Absensi extends BaseController
{
    use ResponseTrait;

    public function scanPage()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/');
        }
        
        $sholatModel = new KegiatanSholatModel();
        $ekskulModel = new KegiatanEkskulModel();

        $data = [
            'title' => 'Scan Absensi',
            'ta_label' => session()->get('tahun_ajaran_label'),
            'sholat' => $sholatModel->findAll(),
            'ekskul' => $ekskulModel->findAll()
        ];
        return view('absensi/scan', $data);
    }

    public function processScan()
    {
        if (!$this->request->isAJAX()) {
            return $this->fail('Invalid Request');
        }

        $qrContent = $this->request->getPost('qr_code');
        $latUser   = $this->request->getPost('latitude');
        $longUser  = $this->request->getPost('longitude');
        $mode      = $this->request->getPost('mode');

        $siswaModel = new SiswaModel();
        $guruModel = new GuruModel();
        
        // Cek User
        $user = $siswaModel->where('nisn', $qrContent)->first();
        $type = 'siswa';
        
        if (!$user) {
            $user = $guruModel->where('nip', $qrContent)->first();
            $type = 'guru';
        }

        if (!$user) {
            // ERROR 1: Data Tidak Ditemukan
            return $this->fail(['error' => 'Data Guru atau Siswa tidak ditemukan di database. Pastikan QR Code valid.']);
        }

        $userId = $user['id'];
        $namaUser = ($type == 'guru') ? $user['nama_guru'] : $user['nama_lengkap'];
        
        // -------------------------------------------------------------
        // LOGIKA SHOLAT & EKSKUL
        // -------------------------------------------------------------
        if ($mode == 'sholat' || $mode == 'ekskul') {
            $kegiatanId = $this->request->getPost('kegiatan_id');
            if(empty($kegiatanId)) {
                return $this->fail(['error' => 'Silakan pilih nama kegiatan terlebih dahulu pada dropdown!']);
            }

            $absenKegiatanModel = new AbsensiKegiatanModel();
            
            $exist = $absenKegiatanModel->where([
                'user_id' => $userId,
                'user_type' => $type,
                'kategori' => $mode,
                'kegiatan_id' => $kegiatanId,
                'tanggal' => date('Y-m-d')
            ])->first();

            if($exist) {
                return $this->fail(['error' => "Hallo {$namaUser}, Anda sudah melakukan absensi untuk kegiatan ini hari ini."]);
            }

            $namaKegiatan = '';
            if($mode == 'sholat') {
                $sModel = new KegiatanSholatModel();
                $item = $sModel->find($kegiatanId);
                $namaKegiatan = $item ? $item['nama_sholat'] : 'Unknown';
            } else {
                $eModel = new KegiatanEkskulModel();
                $item = $eModel->find($kegiatanId);
                $namaKegiatan = $item ? $item['nama_ekskul'] : 'Unknown';
            }

            $absenKegiatanModel->save([
                'user_type' => $type,
                'user_id' => $userId,
                'kategori' => $mode,
                'kegiatan_id' => $kegiatanId,
                'nama_kegiatan' => $namaKegiatan,
                'tanggal' => date('Y-m-d'),
                'jam_absen' => date('H:i:s'),
                'status' => 'Hadir',
                'lokasi_lat' => $latUser,
                'lokasi_long' => $longUser
            ]);

            return $this->respond([
                'status' => 200,
                'message' => "Absensi $mode ($namaKegiatan) Berhasil",
                'nama' => $namaUser
            ]);
        }

        // -------------------------------------------------------------
        // LOGIKA ABSENSI HARIAN (MASUK/PULANG/MAPEL)
        // -------------------------------------------------------------
        
        // Cek Radius GPS (Hanya untuk Masuk & Pulang)
        if ($mode == 'masuk' || $mode == 'pulang') {
            $gpsModel = new SettingGpsModel();
            $settingGps = $gpsModel->first();
            
            if ($settingGps) {
                $distance = $this->calculateDistance($latUser, $longUser, $settingGps['latitude'], $settingGps['longitude']);
                if ($distance > $settingGps['radius_meter']) {
                    return $this->fail(['error' => "Lokasi Anda terlalu jauh ($distance meter). Silakan mendekat ke area sekolah."]);
                }
            }
        }

        $absensiModel = new AbsensiModel();
        $today = date('Y-m-d');
        $timeNow = date('H:i:s');

        // --- LOGIKA MAPEL ---
        if ($mode == 'mapel') {
            $jadwalModel = new JadwalPelajaranModel();
            $absensiMapelModel = new AbsensiMapelModel();
            
            $dayName = $this->getHariIndo($today);
            $taId = session()->get('tahun_ajaran_id'); 
            
            $kelasId = ($type == 'siswa') ? $user['kelas_id'] : null;
            $guruId  = ($type == 'guru') ? $user['id'] : null;

            $jadwal = $jadwalModel->getScheduleForScan($dayName, $timeNow, $taId, $kelasId, $guruId);

            if (!$jadwal) {
                // ERROR 3: Pesan Spesifik Mapel
                if ($type == 'guru') {
                    return $this->fail(['error' => "Yth Bapak/Ibu {$namaUser}, belum saatnya absen pada mapel yang Bapak/Ibu ajarkan atau jadwal sudah berakhir."]);
                } else {
                    return $this->fail(['error' => "Tidak ada jadwal pelajaran yang aktif saat ini untuk kelas Anda."]);
                }
            }

            $existMapel = $absensiMapelModel->where([
                'jadwal_id' => $jadwal['id'],
                'user_id' => $userId,
                'user_type' => $type,
                'tanggal' => $today
            ])->first();

            if($existMapel) {
                return $this->fail(['error' => "Anda sudah absen untuk mata pelajaran {$jadwal['nama_mapel']}."]);
            }

            $absensiMapelModel->save([
                'jadwal_id' => $jadwal['id'],
                'user_id' => $userId,
                'user_type' => $type,
                'tanggal' => $today,
                'jam_absen' => $timeNow,
                'status' => 'Hadir',
                'keterangan' => 'Scan QR'
            ]);

            return $this->respond([
                'status' => 200,
                'message' => "Absen Mapel {$jadwal['nama_mapel']} Berhasil",
                'nama' => $namaUser
            ]);
        }

        // --- LOGIKA ABSENSI HARIAN (MASUK) ---
        $absensi = $absensiModel->where('user_id', $userId)
                                ->where('user_type', $type)
                                ->where('tanggal', $today)
                                ->first();

        $jamSettingModel = new SettingJamModel();
        $jamSetting = $jamSettingModel->where('type', $type)
                                      ->where('hari', $this->getHariIndo($today))
                                      ->first();
        
        if(!$jamSetting) {
             $jamSetting = $jamSettingModel->where('type', $type)->first(); 
        }

        if ($mode == 'masuk') {
            if ($absensi) {
                return $this->fail(['error' => "Halo {$namaUser}, Anda sudah melakukan absen masuk hari ini!"]);
            }

            $status = 'Hadir';
            $keterangan = 'Tepat Waktu';

            if ($jamSetting) {
                // ERROR 2: Pengambilan Jam Masuk Berakhir (Cek jika sudah masuk jam pulang)
                if (isset($jamSetting['jam_pulang_mulai']) && $timeNow >= $jamSetting['jam_pulang_mulai']) {
                    return $this->fail(['error' => "Pengambilan jam masuk sudah berakhir (Waktu Habis/Masuk Jam Pulang)."]);
                }

                if ($timeNow > $jamSetting['jam_masuk_akhir']) {
                    $status = 'Terlambat';
                    $keterangan = 'Terlambat Masuk';
                } elseif ($timeNow < $jamSetting['jam_masuk_mulai']) {
                    // ERROR 2: Belum Waktunya
                    return $this->fail(['error' => "Maaf {$namaUser}, belum saatnya pengambilan jam masuk."]);
                }
            }

            $absensiModel->insert([
                'user_type' => $type,
                'user_id' => $userId,
                'tanggal' => $today,
                'jam_masuk' => $timeNow,
                'status' => $status,
                'keterangan' => $keterangan,
                'lokasi_lat' => $latUser,
                'lokasi_long' => $longUser
            ]);

            $noWa = ($type == 'siswa') ? $user['no_wa_ortu'] : $user['no_wa'];
            $this->sendWhatsApp($noWa, "Info Absensi: {$namaUser} telah hadir pada $timeNow. Status: $status.");

            return $this->respond([
                'status' => 200,
                'message' => 'Absen Masuk Berhasil',
                'nama' => $namaUser
            ]);

        } elseif ($mode == 'pulang') {
            if (!$absensi) {
                return $this->fail(['error' => "Anda belum absen masuk hari ini, tidak bisa melakukan absen pulang."]);
            }
            if ($absensi['jam_pulang'] != null && $absensi['jam_pulang'] != '00:00:00') {
                return $this->fail(['error' => "Halo {$namaUser}, Anda sudah absen pulang sebelumnya."]);
            }

            $keterangan = $absensi['keterangan'];
            $status = $absensi['status'];

            if ($jamSetting) {
                if ($timeNow < $jamSetting['jam_pulang_mulai']) {
                    $status = 'Cepat Pulang';
                    $keterangan .= ' (Pulang Cepat)';
                }
            }

            $absensiModel->update($absensi['id'], [
                'jam_pulang' => $timeNow,
                'status' => $status,
                'keterangan' => $keterangan
            ]);

            $noWa = ($type == 'siswa') ? $user['no_wa_ortu'] : $user['no_wa'];
            $this->sendWhatsApp($noWa, "Info Absensi: {$namaUser} telah pulang pada $timeNow.");

            return $this->respond([
                'status' => 200,
                'message' => 'Absen Pulang Berhasil',
                'nama' => $namaUser
            ]);
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371000; 
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    private function getHariIndo($dateStr) {
        $hariInggris = date('l', strtotime($dateStr));
        $map = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        return $map[$hariInggris];
    }

    private function sendWhatsApp($target, $message)
    {
        $settingModel = new SettingWhatsappModel();
        $config = $settingModel->first();

        if (!$config || empty($config['wa_gateway_url'])) {
            return false; 
        }

        $url = $config['wa_gateway_url'];
        $token = $config['wa_api_token'];

        $target = preg_replace('/[^0-9]/', '', $target);
        if (substr($target, 0, 1) == '0') {
            $target = '62' . substr($target, 1);
        }
        if (strpos($target, '@c.us') === false) {
            $target = $target . '@c.us'; 
        }

        $data = [
            'phone' => $target,
            'message' => $message,
            'token' => $token
        ];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }
    
    // Fungsi dummy untuk kompatibilitas jika ada rute lama yang mengarah kesini
    public function edit($id) {} 
    public function updateManual() {}
    public function input() {}
    public function saveManual() {}
}