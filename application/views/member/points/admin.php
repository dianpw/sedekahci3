<?php
defined('BASEPATH') OR exit('No direct script access allowed');
if ($this->session->userdata('role') != 'admin') {
    redirect('points');
}
$active_tab = 'point';
$this->load->view('templates/header', ['title' => 'Manajemen Poin Admin']);
?>
            <!-- Empty Points Distribution -->
            <div class="card-section">
                <div class="card-header">
                    Distribusi Poin Kosong
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="<?= base_url('points/admin_grant_empty_points') ?>" method="post">
                                <div class="mb-4">
                                    <label class="form-label">Username Tujuan</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" name="target_username" class="form-control" placeholder="Masukkan username tujuan" required>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Jumlah Poin Kosong</label>
                                    <div class="input-group">
                                        <input type="number" name="empty_points" class="form-control" placeholder="Masukkan jumlah poin" min="1" required>
                                        <span class="input-group-text">Poin</span>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Masa Berlaku (hari)</label>
                                    <div class="input-group">
                                        <input type="number" name="expiry_days" class="form-control" placeholder="Contoh: 7" min="1" required>
                                        <span class="input-group-text">Hari</span>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control" placeholder="Masukkan password akun Anda" required>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-download">
                                        <i class="fas fa-gift mr-2"></i> Berikan Poin Kosong
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card bg-light h-100">
                                <div class="card-header bg-gradient-orange text-white">
                                    <i class="fas fa-info-circle mr-2"></i> Informasi Poin Kosong
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Tentang Poin Kosong</h6>
                                        <ul>
                                            <li>Poin kosong bernilai gratis dan diberikan oleh admin untuk keperluan marketing</li>
                                            <li>Poin kosong memiliki masa berlaku terbatas yang ditentukan oleh admin</li>
                                            <li>Setelah masa berlaku habis, poin kosong akan direset menjadi 0</li>
                                            <li>Ketika digunakan untuk mendaftarkan member baru, tidak akan menghasilkan bonus ke upline</li>
                                            <li>Member yang diregister dengan poin kosong tetap bisa menghasilkan bonus jika memiliki downline dari poin reguler</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Contoh Penggunaan</h6>
                                        <p>Anda bisa memberikan poin kosong kepada member aktif untuk mendorong mereka merekrut lebih banyak member dalam periode waktu tertentu.</p>
                                        <p>Misalnya, berikan 5 poin kosong dengan masa berlaku 7 hari untuk campaign akhir pekan.</p>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        Gunakan poin kosong secara bijak untuk strategi marketing Anda. Batasi jumlah dan masa berlaku sesuai kebutuhan.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Empty Points History -->
            <div class="card-section">
                <div class="card-header">
                    Riwayat Distribusi Poin Kosong
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Username Tujuan</th>
                                    <th>Jumlah Poin</th>
                                    <th>Masa Berlaku</th>
                                    <th>Diberikan Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data akan diisi melalui controller -->
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-exclamation-circle text-warning mr-2"></i> Riwayat distribusi poin kosong akan ditampilkan di sini
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
