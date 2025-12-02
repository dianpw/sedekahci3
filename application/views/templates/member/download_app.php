<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Download Aplikasi']);
?>
<div class="container">
    <div class="app-download-container">
        <div class="app-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-sun"></i>
                </div>
                <div>
                    <h1>Program Sedekah</h1>
                    <p>Sistem Matahari Unlimited Titik</p>
                </div>
            </div>
        </div>
        
        <div class="app-content">
            <h2 class="mb-3">Unduh Aplikasi Mobile</h2>
            <p class="text-muted mb-4">Dirancang khusus untuk perangkat mobile, memberikan pengalaman yang lebih baik dan fitur lebih lengkap</p>
            
            <div class="qr-code">
                <!-- QR Code bisa diisi dengan gambar QR code yang sesuai -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= base_url() ?>" alt="QR Code Download App">
            </div>
            
            <p class="text-muted"><i class="fas fa-qrcode me-2"></i> Tekan dan tahan untuk memindai QR code</p>
            
            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="feature-text">Mobile First</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="feature-text">Cepat & Ringan</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-text">Keamanan Tinggi</div>
                </div>
            </div>
            
            <div class="app-description">
                <h5>Fitur Utama Aplikasi</h5>
                <ul>
                    <li>Dashboard komisi real-time</li>
                    <li>Visualisasi jaringan sistem matahari</li>
                    <li>Penarikan komisi otomatis</li>
                    <li>Notifikasi transaksi langsung</li>
                    <li>Akses ke produk digital eksklusif</li>
                </ul>
            </div>
            
            <a href="#" class="btn-download mt-3">
                <i class="fas fa-download"></i> Unduh Sekarang
            </a>
            
            <div class="instructions mt-4">
                <h5>Instruksi Pengunduhan</h5>
                <p><i class="fas fa-qrcode me-2 text-primary"></i> Pindai QR code di atas menggunakan kamera ponsel Anda</p>
                <p><i class="fas fa-mobile-alt me-2 text-success"></i> Buka aplikasi kamera dan arahkan ke QR code</p>
                <p><i class="fas fa-external-link-alt me-2 text-warning"></i> Ikuti tautan yang muncul untuk mengunduh aplikasi</p>
            </div>
        </div>
        
        <div class="app-footer">
            Belum memiliki akun? <a href="<?= base_url('auth/register') ?>">Daftar sekarang</a> | 
            <a href="<?= base_url('auth/login') ?>">Masuk dengan akun yang ada</a>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
