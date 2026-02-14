<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Styling Dropdown Keren */
    .dropdown-mode-btn {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 2px solid #eef2f7;
        color: #435ebe;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 15px 20px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .dropdown-mode-btn:hover, .dropdown-mode-btn:focus {
        background: white;
        border-color: #435ebe;
        color: #435ebe;
        box-shadow: 0 8px 25px rgba(67, 94, 190, 0.2);
    }
    .dropdown-menu-mode {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        padding: 10px;
        margin-top: 10px !important;
    }
    .dropdown-item-mode {
        border-radius: 10px;
        padding: 12px 15px;
        font-weight: 600;
        color: #607080;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dropdown-item-mode:hover {
        background: #f2f7ff;
        color: #435ebe;
        transform: translateX(5px);
    }
    .dropdown-item-mode.active {
        background: #435ebe;
        color: white !important;
    }
    .dropdown-item-mode.active i { color: white !important; }

    /* Scanner Card Styling */
    .card-scanner {
        border: none;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .scanner-overlay {
        position: relative;
        background: #000;
        border-radius: 20px;
        overflow: hidden;
    }

    #reader video {
        border-radius: 20px !important;
        object-fit: cover;
    }

    /* GPS Info Box */
    .gps-info-box {
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        padding: 8px 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #555;
        border: 1px solid #eef2f7;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
</style>

<!-- Audio Element (Hidden) -->
<audio id="success-beep" src="<?= base_url('assets/beep.mp3') ?>" preload="auto"></audio>

<div class="page-heading text-center mb-4">
    <h3 class="fw-bold text-primary">Scan Absensi</h3>
    <p class="text-muted mb-0">Tahun Ajaran: <span class="badge bg-light-primary text-primary"><?= $ta_label ?></span></p>
</div>

<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        
        <!-- DROPDOWN MODE ABSENSI -->
        <div class="dropdown w-100 mb-4">
            <button class="btn dropdown-mode-btn w-100 dropdown-toggle" type="button" id="modeDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <span id="currentModeDisplay">
                    <i class="bi bi-box-arrow-in-right me-2 text-success"></i> Absen Masuk
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-mode w-100" aria-labelledby="modeDropdownBtn">
                <li><a class="dropdown-item dropdown-item-mode active" href="#" onclick="setMode('masuk', 'Absen Masuk', 'bi-box-arrow-in-right', 'text-success', this)"><i class="bi bi-box-arrow-in-right text-success"></i> Masuk</a></li>
                <li><a class="dropdown-item dropdown-item-mode" href="#" onclick="setMode('pulang', 'Absen Pulang', 'bi-box-arrow-left', 'text-danger', this)"><i class="bi bi-box-arrow-left text-danger"></i> Pulang</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item dropdown-item-mode" href="#" onclick="setMode('mapel', 'Absen Mapel', 'bi-book', 'text-primary', this)"><i class="bi bi-book text-primary"></i> Mata Pelajaran</a></li>
                <li><a class="dropdown-item dropdown-item-mode" href="#" onclick="setMode('sholat', 'Absen Sholat', 'bi-brightness-alt-high', 'text-info', this)"><i class="bi bi-brightness-alt-high text-info"></i> Sholat</a></li>
                <li><a class="dropdown-item dropdown-item-mode" href="#" onclick="setMode('ekskul', 'Absen Ekskul', 'bi-dribbble', 'text-warning', this)"><i class="bi bi-dribbble text-warning"></i> Ekstrakurikuler</a></li>
            </ul>
        </div>

        <div class="card card-scanner mb-3">
            <div class="card-body p-3">
                <!-- Dropdown Kegiatan (Muncul Dinamis) -->
                <div id="activity-container" class="d-none mb-3">
                    <label class="form-label fw-bold text-muted small ps-1" id="activity-label">Pilih Kegiatan:</label>
                    
                    <!-- Dropdown Sholat -->
                    <select id="select-sholat" class="form-select form-select-lg shadow-sm border-0 bg-light d-none">
                        <option value="" selected disabled>-- Pilih Sholat --</option>
                        <?php foreach($sholat as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= $s['nama_sholat'] ?> (<?= substr($s['jam_mulai'],0,5) ?>)</option>
                        <?php endforeach; ?>
                    </select>

                    <!-- Dropdown Ekskul -->
                    <select id="select-ekskul" class="form-select form-select-lg shadow-sm border-0 bg-light d-none">
                        <option value="" selected disabled>-- Pilih Ekskul --</option>
                        <?php foreach($ekskul as $e): ?>
                            <option value="<?= $e['id'] ?>"><?= $e['nama_ekskul'] ?> (<?= $e['hari'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Kamera Wrapper -->
                <div class="scanner-overlay text-center">
                    <div id="reader" class="w-100"></div>
                </div>
                
                <!-- Status & GPS -->
                <div class="text-center mt-3">
                    <div id="gps-container" class="mb-2">
                        <div class="gps-info-box">
                            <i class="bi bi-geo-alt-fill text-danger animate__animated animate__pulse animate__infinite"></i>
                            <span id="gps-text">Mencari Lokasi...</span>
                        </div>
                    </div>
                    <p id="scan-status" class="text-muted small fw-bold">Arahkan kamera ke QR Code</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentMode = 'masuk';
    let isProcessing = false;
    let userLat = null;
    let userLong = null;
    const beepSound = document.getElementById('success-beep');

    // Konfigurasi Toast untuk Notifikasi
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // Fungsi Set Mode dari Dropdown
    function setMode(mode, label, iconClass, colorClass, element) {
        currentMode = mode;
        
        // Update Tampilan Tombol Dropdown Utama
        const display = document.getElementById('currentModeDisplay');
        display.innerHTML = `<i class="bi ${iconClass} me-2 ${colorClass}"></i> ${label}`;
        
        // Update Active State di List
        document.querySelectorAll('.dropdown-item-mode').forEach(el => el.classList.remove('active'));
        if(element) element.classList.add('active');

        // Logika Tampil/Sembunyi Dropdown Kegiatan
        const container = document.getElementById('activity-container');
        const selSholat = document.getElementById('select-sholat');
        const selEkskul = document.getElementById('select-ekskul');
        const labelKegiatan = document.getElementById('activity-label');

        // Reset
        selSholat.classList.add('d-none');
        selEkskul.classList.add('d-none');
        container.classList.add('d-none');
        selSholat.value = "";
        selEkskul.value = "";

        if (mode === 'sholat') {
            container.classList.remove('d-none');
            selSholat.classList.remove('d-none');
            labelKegiatan.innerText = 'Pilih Sholat:';
        } else if (mode === 'ekskul') {
            container.classList.remove('d-none');
            selEkskul.classList.remove('d-none');
            labelKegiatan.innerText = 'Pilih Ekstrakurikuler:';
        }
    }

    // Fungsi Update GPS Real-time
    function initGPS() {
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(
                (position) => {
                    userLat = position.coords.latitude;
                    userLong = position.coords.longitude;
                    
                    // Update UI text
                    const latShort = userLat.toFixed(5);
                    const longShort = userLong.toFixed(5);
                    document.getElementById('gps-text').innerText = `${latShort}, ${longShort}`;
                    
                    // Ubah warna ikon jadi hijau tanda aktif
                    document.querySelector('.gps-info-box i').classList.remove('text-danger');
                    document.querySelector('.gps-info-box i').classList.add('text-success');
                },
                (error) => {
                    document.getElementById('gps-text').innerText = "GPS Error/Non-Aktif";
                    document.querySelector('.gps-info-box i').classList.add('text-danger');
                },
                { enableHighAccuracy: true }
            );
        } else {
            document.getElementById('gps-text').innerText = "Browser Tidak Support GPS";
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return;

        // Validasi Kegiatan
        let kegiatanId = null;
        if (currentMode === 'sholat') {
            kegiatanId = document.getElementById('select-sholat').value;
            if (!kegiatanId) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Pilih Kegiatan Sholat terlebih dahulu!'
                });
                return;
            }
        }
        if (currentMode === 'ekskul') {
            kegiatanId = document.getElementById('select-ekskul').value;
            if (!kegiatanId) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Pilih Kegiatan Ekskul terlebih dahulu!'
                });
                return;
            }
        }

        // Validasi GPS sebelum kirim
        if (userLat === null || userLong === null) {
            Toast.fire({
                icon: 'warning',
                title: 'Menunggu GPS...',
                text: 'Koordinat lokasi belum ditemukan.'
            });
            return;
        }

        isProcessing = true;
        document.getElementById('scan-status').innerText = "Memproses Data...";
        document.getElementById('scan-status').className = "text-primary fw-bold small";

        sendData(decodedText, userLat, userLong, kegiatanId);
    }

    function sendData(qr, lat, long, kegiatanId) {
        let formData = new FormData();
        formData.append('qr_code', qr);
        formData.append('latitude', lat);
        formData.append('longitude', long);
        formData.append('mode', currentMode);
        
        if (kegiatanId) {
            formData.append('kegiatan_id', kegiatanId);
        }

        fetch('<?= base_url('absensi/scan-process') ?>', {
            method: 'POST',
            body: formData,
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(res => res.json())
        .then(data => {
            if(data.status == 200) {
                // Play Beep Sound
                beepSound.currentTime = 0; // Rewind to start
                beepSound.play().catch(e => console.log('Audio play failed', e));

                // Show Success Toast
                Toast.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: `${data.message}<br><b>${data.nama}</b>`
                });
            } else {
                // Parse Error Message
                let errorMessage = 'Terjadi kesalahan.';
                if (data.messages) {
                    if (typeof data.messages === 'object') {
                        errorMessage = Object.values(data.messages).join('<br>');
                    } else {
                        errorMessage = data.messages;
                    }
                } else if (data.error) {
                    errorMessage = data.error;
                }

                // Show Error Toast
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    html: errorMessage
                });
            }
        })
        .catch((err) => {
            console.error(err);
            Toast.fire({
                icon: 'error',
                title: 'Error Koneksi',
                text: 'Gagal menghubungi server.'
            });
        })
        .finally(() => {
            document.getElementById('scan-status').innerText = "Arahkan kamera ke QR Code";
            document.getElementById('scan-status').className = "text-muted small fw-bold";
            // Delay agar tidak double scan
            setTimeout(() => isProcessing = false, 2500);
        });
    }

    // Init Scanner
    let scanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
    scanner.render(onScanSuccess);
    
    // Init GPS
    initGPS();
</script>
<?= $this->endSection() ?>