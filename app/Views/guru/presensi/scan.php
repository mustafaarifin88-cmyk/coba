<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .card-scan {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        background: #fff;
    }

    .info-header {
        background: linear-gradient(135deg, #435ebe 0%, #25396f 100%);
        padding: 30px;
        color: white;
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(67, 94, 190, 0.3);
    }

    .info-header::after {
        content: '';
        position: absolute;
        right: -20px;
        bottom: -20px;
        width: 120px;
        height: 120px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .scan-area {
        position: relative;
        width: 100%;
        background: #000;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    #reader {
        width: 100%;
        border: none !important;
    }
    
    #reader video {
        border-radius: 20px;
        object-fit: cover;
    }

    /* Hilangkan elemen bawaan library yang tidak perlu */
    #reader__dashboard_section_csr span, 
    #reader__dashboard_section_swaplink { 
        display: none !important; 
    }

    .recent-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #eef2f7;
        height: 100%;
    }

    .recent-item {
        display: flex;
        align-items: center;
        padding: 12px;
        border-bottom: 1px solid #f8f9fa;
        animation: slideIn 0.4s ease-out;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .student-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #435ebe;
        margin-right: 15px;
        font-weight: bold;
    }

    .stat-box {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(5px);
        border-radius: 15px;
        padding: 15px;
        text-align: center;
        min-width: 100px;
    }

    .scan-status-text {
        font-size: 0.9rem;
        color: #64748b;
        margin-top: 10px;
        font-weight: 500;
    }

    .btn-back {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 12px;
        padding: 8px 20px;
        text-decoration: none;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-back:hover {
        background: white;
        color: #435ebe;
    }
</style>

<div class="page-content">
    <div class="row">
        <div class="col-12 col-lg-8 mb-4">
            <div class="info-header d-flex justify-content-between align-items-center">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <a href="<?= base_url('guru/presensi') ?>" class="btn-back">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold">
                            <?= $jadwal['nama_kelas'] ?>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-0 text-white"><?= $jadwal['nama_mapel'] ?></h3>
                    <p class="mb-0 text-white-50">Silakan scan QR Code siswa untuk absensi.</p>
                </div>
                <div class="stat-box d-none d-md-block">
                    <h1 class="fw-bold mb-0 text-white" id="count-display"><?= $total_hadir ?></h1>
                    <small class="text-white-50">Siswa Hadir</small>
                </div>
            </div>

            <div class="card card-scan p-4">
                <div class="scan-area shadow-sm">
                    <div id="reader"></div>
                </div>
                <div class="text-center">
                    <div class="spinner-grow text-primary spinner-grow-sm me-2" role="status"></div>
                    <span class="scan-status-text">Kamera aktif, menunggu QR Code...</span>
                </div>
                
                <!-- Audio Beep -->
                <audio id="beep-sound" src="<?= base_url('assets/audio/beep.mp3') ?>"></audio>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="recent-card shadow-sm">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i> Kehadiran Terbaru</h6>
                    <div class="d-md-none badge bg-primary rounded-pill" id="mobile-count"><?= $total_hadir ?> Hadir</div>
                </div>
                <div class="p-2" id="recent-list" style="max-height: 500px; overflow-y: auto;">
                    <div class="text-center py-5 text-muted empty-state">
                        <i class="bi bi-qr-code-scan fs-1 opacity-25 mb-2 d-block"></i>
                        Belum ada siswa yang scan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let isProcessing = false;
    let currentCount = <?= $total_hadir ?>;
    const jadwalId = <?= $jadwal['id'] ?>;
    const beepSound = document.getElementById('beep-sound');

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return;
        isProcessing = true;

        // Play sound (jika file ada, opsional)
        if(beepSound) {
            beepSound.play().catch(e => console.log('Audio play blocked'));
        }

        // Tampilkan loading sementara
        Swal.fire({
            title: 'Memproses...',
            text: 'Mencatat kehadiran siswa',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Kirim Data via AJAX
        let formData = new FormData();
        formData.append('qr_code', decodedText);
        formData.append('jadwal_id', jadwalId);

        fetch('<?= base_url('guru/presensi/process-scan') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update UI Success
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false,
                    backdrop: `rgba(0,0,123,0.1)`
                });

                // Update Counter
                currentCount++;
                document.getElementById('count-display').innerText = currentCount;
                if(document.getElementById('mobile-count')) {
                    document.getElementById('mobile-count').innerText = currentCount + ' Hadir';
                }

                // Add to Recent List
                addToRecentList(data.siswa);

            } else {
                // Show Error
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message || 'Terjadi kesalahan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal menghubungi server.',
            });
        })
        .finally(() => {
            // Delay scan berikutnya 2 detik
            setTimeout(() => {
                isProcessing = false;
            }, 2000);
        });
    }

    function addToRecentList(siswa) {
        const list = document.getElementById('recent-list');
        const emptyState = list.querySelector('.empty-state');
        if (emptyState) emptyState.remove();

        const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const initial = siswa.nama_lengkap.charAt(0).toUpperCase();

        const itemHtml = `
            <div class="recent-item">
                <div class="student-avatar shadow-sm">
                    ${initial}
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark text-truncate" style="max-width: 180px;">${siswa.nama_lengkap}</h6>
                    <small class="text-muted">${siswa.nisn}</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-light-success text-success border border-success rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i> ${time}
                    </span>
                </div>
            </div>
        `;

        list.insertAdjacentHTML('afterbegin', itemHtml);
    }

    function onScanFailure(error) {
        // Handle scan failure, usually better to ignore to avoid console spam
        // console.warn(`Code scan error = ${error}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>
<?= $this->endSection() ?>