<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::index');
$routes->get('tools', 'Tools::index');

$routes->group('auth', function($routes) {
    $routes->get('/', 'Auth::index');
    $routes->post('process', 'Auth::process');
    $routes->get('logout', 'Auth::logout');
});

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('scan', 'Absensi::scanPage');
    $routes->post('absensi/scan-process', 'Absensi::processScan');
});

$routes->group('petugas', ['filter' => 'auth:petugas'], function($routes) {
    $routes->get('dashboard', 'Petugas\Dashboard::index');
    $routes->get('data-absensi', 'Petugas\DataAbsensi::index');
});

$routes->group('guru', ['filter' => 'auth:guru'], function($routes) {
    $routes->get('dashboard', 'Guru\Dashboard::index');
    $routes->get('kelas', 'Guru\Kelas::index');
    $routes->get('kelas/detail/(:num)', 'Guru\Kelas::detail/$1');
    
    // Jurnal
    $routes->get('jurnal', 'Guru\Jurnal::index');
    $routes->get('jurnal/new', 'Guru\Jurnal::new');
    $routes->post('jurnal/create', 'Guru\Jurnal::create');
    $routes->get('jurnal/edit/(:num)', 'Guru\Jurnal::edit/$1');
    $routes->post('jurnal/update/(:num)', 'Guru\Jurnal::update/$1');
    $routes->get('jurnal/delete/(:num)', 'Guru\Jurnal::delete/$1');
    $routes->get('jurnal/get-siswa/(:num)', 'Guru\Jurnal::getSiswa/$1');

    // Presensi & Koreksi Mapel (BARU)
    $routes->get('presensi', 'Guru\Presensi::index');
    $routes->get('presensi/scan/(:num)', 'Guru\Presensi::scan/$1');
    $routes->post('presensi/process-scan', 'Guru\Presensi::processScan');
    
    $routes->get('koreksi-mapel', 'Guru\KoreksiMapel::index'); // NEW
    $routes->post('koreksi-mapel/process', 'Guru\KoreksiMapel::process'); // NEW

    // Penilaian
    $routes->get('penilaian', 'Guru\Penilaian::index');
    $routes->get('penilaian/new', 'Guru\Penilaian::new');
    $routes->post('penilaian/create', 'Guru\Penilaian::create');
    $routes->get('penilaian/edit/(:num)', 'Guru\Penilaian::edit/$1');
    $routes->post('penilaian/update/(:num)', 'Guru\Penilaian::update/$1');
    $routes->get('penilaian/delete/(:num)', 'Guru\Penilaian::delete/$1');
    $routes->get('penilaian/input/(:num)', 'Guru\Penilaian::input/$1');
    $routes->post('penilaian/save-grades/(:num)', 'Guru\Penilaian::saveGrades/$1');

    // Perangkat Ajar
    $routes->get('perangkat-ajar', 'Guru\PerangkatAjar::index');
    $routes->get('perangkat-ajar/new', 'Guru\PerangkatAjar::new');
    $routes->post('perangkat-ajar/create', 'Guru\PerangkatAjar::create');
    $routes->get('perangkat-ajar/edit/(:num)', 'Guru\PerangkatAjar::edit/$1');
    $routes->post('perangkat-ajar/update/(:num)', 'Guru\PerangkatAjar::update/$1');
    $routes->get('perangkat-ajar/delete/(:num)', 'Guru\PerangkatAjar::delete/$1');
    $routes->get('perangkat-ajar/download/(:num)', 'Guru\PerangkatAjar::download/$1');

    // Kedisiplinan
    $routes->get('kedisiplinan', 'Guru\Kedisiplinan::index');
    $routes->get('kedisiplinan/new', 'Guru\Kedisiplinan::new');
    $routes->post('kedisiplinan/create', 'Guru\Kedisiplinan::create');
    $routes->get('kedisiplinan/delete/(:num)', 'Guru\Kedisiplinan::delete/$1');
    $routes->get('kedisiplinan/get-siswa/(:num)', 'Guru\Kedisiplinan::getSiswa/$1');
    $routes->get('kedisiplinan/get-poin/(:num)', 'Guru\Kedisiplinan::getPoin/$1');

    $routes->get('laporan', 'Guru\Laporan::index');
    
    $routes->get('profil', 'Guru\Profil::index');
    $routes->post('profil/update', 'Guru\Profil::update');
});

$routes->group('siswa', ['filter' => 'auth:siswa'], function($routes) {
    $routes->get('dashboard', 'Siswa\Dashboard::index');
    $routes->get('laporan', 'Siswa\Laporan::index');
    $routes->get('profil', 'Siswa\Profil::index');
    $routes->post('profil/update', 'Siswa\Profil::update');
});

$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->post('dashboard/switch-ta', 'Admin\Dashboard::switchTahunAjaran');

    $routes->get('sekolah', 'Admin\Sekolah::index');
    $routes->post('sekolah/update', 'Admin\Sekolah::update');

    $routes->get('tahun-ajaran', 'Admin\TahunAjaran::index');
    $routes->post('tahun-ajaran/create', 'Admin\TahunAjaran::create');
    $routes->get('tahun-ajaran/active/(:num)', 'Admin\TahunAjaran::setActive/$1');
    $routes->get('tahun-ajaran/delete/(:num)', 'Admin\TahunAjaran::delete/$1');

    $routes->get('mapel', 'Admin\Mapel::index');
    $routes->post('mapel/save', 'Admin\Mapel::save');
    $routes->get('mapel/delete/(:num)', 'Admin\Mapel::delete/$1');

    $routes->get('kelas', 'Admin\Kelas::index');
    $routes->get('kelas/new', 'Admin\Kelas::new');
    $routes->post('kelas/create', 'Admin\Kelas::create');
    $routes->get('kelas/edit/(:num)', 'Admin\Kelas::edit/$1');
    $routes->post('kelas/update/(:num)', 'Admin\Kelas::update/$1');
    $routes->get('kelas/students/(:num)', 'Admin\Kelas::students/$1');
    $routes->get('kelas/download-qr/(:num)', 'Admin\Kelas::downloadQr/$1');
    $routes->get('kelas/delete/(:num)', 'Admin\Kelas::delete/$1');

    $routes->get('siswa', 'Admin\Siswa::index');
    $routes->get('siswa/new', 'Admin\Siswa::new');
    $routes->post('siswa/create', 'Admin\Siswa::create');
    $routes->get('siswa/edit/(:num)', 'Admin\Siswa::edit/$1');
    $routes->post('siswa/update/(:num)', 'Admin\Siswa::update/$1');
    $routes->post('siswa/import', 'Admin\Siswa::import');
    $routes->get('siswa/download-template', 'Admin\Siswa::downloadTemplate');
    $routes->get('siswa/delete/(:num)', 'Admin\Siswa::delete/$1');

    $routes->get('guru', 'Admin\Guru::index');
    $routes->get('guru/new', 'Admin\Guru::new');
    $routes->post('guru/create', 'Admin\Guru::create');
    $routes->get('guru/edit/(:num)', 'Admin\Guru::edit/$1'); 
    $routes->post('guru/update/(:num)', 'Admin\Guru::update/$1'); 
    $routes->post('guru/import', 'Admin\Guru::import'); 
    $routes->get('guru/download-template', 'Admin\Guru::downloadTemplate'); 
    $routes->get('guru/delete/(:num)', 'Admin\Guru::delete/$1');

    $routes->get('pelanggaran', 'Admin\Pelanggaran::index');
    $routes->get('pelanggaran/new', 'Admin\Pelanggaran::new');
    $routes->post('pelanggaran/create', 'Admin\Pelanggaran::create');
    $routes->get('pelanggaran/edit/(:num)', 'Admin\Pelanggaran::edit/$1');
    $routes->post('pelanggaran/update/(:num)', 'Admin\Pelanggaran::update/$1');
    $routes->get('pelanggaran/delete/(:num)', 'Admin\Pelanggaran::delete/$1');

    $routes->get('jadwal-pelajaran', 'Admin\JadwalPelajaran::index');
    $routes->post('jadwal-pelajaran/save', 'Admin\JadwalPelajaran::save');
    $routes->get('jadwal-pelajaran/delete/(:num)', 'Admin\JadwalPelajaran::delete/$1');

    $routes->get('jadwal', 'Admin\Jadwal::index');
    $routes->post('jadwal/save-sholat', 'Admin\Jadwal::saveSholat');
    $routes->get('jadwal/delete-sholat/(:num)', 'Admin\Jadwal::deleteSholat/$1');
    $routes->post('jadwal/save-ekskul', 'Admin\Jadwal::saveEkskul');
    $routes->post('jadwal/update-ekskul', 'Admin\Jadwal::updateEkskul');
    $routes->get('jadwal/delete-ekskul/(:num)', 'Admin\Jadwal::deleteEkskul/$1');

    $routes->get('libur-nasional', 'Admin\LiburNasional::index');
    $routes->get('libur-nasional/new', 'Admin\LiburNasional::new');
    $routes->post('libur-nasional/create', 'Admin\LiburNasional::create');
    $routes->get('libur-nasional/edit/(:num)', 'Admin\LiburNasional::edit/$1'); 
    $routes->post('libur-nasional/update/(:num)', 'Admin\LiburNasional::update/$1'); 
    $routes->get('libur-nasional/delete/(:num)', 'Admin\LiburNasional::delete/$1');

    $routes->get('absensi/input', 'Admin\Absensi::input');
    $routes->post('absensi/create', 'Admin\Absensi::create');
    $routes->get('absensi/edit/(:num)', 'Admin\Absensi::edit/$1');
    $routes->post('absensi/update', 'Admin\Absensi::updateManual');

    $routes->get('koreksi', 'Admin\Koreksi::index');
    $routes->get('koreksi/filter', 'Admin\Koreksi::filter'); 
    $routes->post('koreksi/process', 'Admin\Koreksi::process'); 

    $routes->get('laporan', 'Admin\Laporan::index');
    $routes->post('laporan/cetak-guru-detail', 'Admin\Laporan::cetakGuruDetail');
    $routes->post('laporan/cetak-siswa-detail', 'Admin\Laporan::cetakSiswaDetail');
    $routes->post('laporan/cetak-guru-rekap', 'Admin\Laporan::cetakGuruRekap'); 
    $routes->post('laporan/cetak-siswa-rekap', 'Admin\Laporan::cetakSiswaRekap'); 

    $routes->get('laporan-mapel', 'Admin\LaporanMapel::index');
    $routes->post('laporan-mapel/cetak', 'Admin\LaporanMapel::cetak');

    $routes->get('laporan-kegiatan', 'Admin\LaporanKegiatan::index');
    $routes->post('laporan-kegiatan/cetak', 'Admin\LaporanKegiatan::cetak');
    $routes->get('koreksi-kegiatan', 'Admin\LaporanKegiatan::koreksi'); 
    $routes->post('laporan-kegiatan/process-koreksi', 'Admin\LaporanKegiatan::processKoreksi');

    $routes->get('cetak-kartu', 'Admin\CetakKartu::index');
    $routes->post('cetak-kartu/proses-guru', 'Admin\CetakKartu::prosesGuru');
    $routes->post('cetak-kartu/proses-siswa', 'Admin\CetakKartu::prosesSiswa'); 
    $routes->post('cetak-kartu/proses-kelas', 'Admin\CetakKartu::prosesKelas'); 

    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/new', 'Admin\Users::new');
    $routes->post('users/create', 'Admin\Users::create');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');

    $routes->get('profil', 'Admin\Profil::index');
    $routes->post('profil/update', 'Admin\Profil::update');

    $routes->get('setting-jam', 'Admin\SettingJam::index');
    $routes->post('setting-jam/update', 'Admin\SettingJam::update');

    $routes->get('setting-gps', 'Admin\SettingGps::index');
    $routes->post('setting-gps/save', 'Admin\SettingGps::save');

    $routes->get('setting-print', 'Admin\SettingPrint::index');
    $routes->post('setting-print/save', 'Admin\SettingPrint::save');

    $routes->get('setting-whatsapp', 'Admin\SettingWhatsapp::index');
    $routes->post('setting-whatsapp/save', 'Admin\SettingWhatsapp::save');
    
    $routes->get('whatsapp', 'Admin\Whatsapp::index'); 

    $routes->get('setting-theme', 'Admin\SettingTheme::index');
    $routes->post('setting-theme/update', 'Admin\SettingTheme::update');

    $routes->get('updater', 'Admin\Updater::index');
    $routes->post('updater/process', 'Admin\Updater::process'); 

    $routes->get('help', 'Admin\Help::index');

});