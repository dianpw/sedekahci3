<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'register';
$this->load->view('templates/header', ['title' => 'Daftar Member Baru']);
?>
            <!-- Register Form -->
            <div class="card-section">
                <div class="card-header">
                    Daftar Member Baru
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
                            </div>
                            <?php endif; ?>
                            
                            <form action="<?= base_url('member/register') ?>" method="post">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Lengkap</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            <input type="text" name="full_name" class="form-control" placeholder="Nama lengkap Anda" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-at"></i>
                                            </span>
                                            <input type="text" name="username" class="form-control" placeholder="Username unik Anda" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Telepon</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-phone"></i>
                                            </span>
                                            <input type="tel" name="phone" class="form-control" placeholder="Contoh: 081234567890" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                            <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Akun Dana</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-wallet"></i>
                                            </span>
                                            <input type="text" name="dana_account" class="form-control" placeholder="Contoh: 081234567890" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                        <label class="form-check-label" for="terms">
                                            Saya menyetujui <a href="#" style="color: var(--primary-color);">syarat dan ketentuan</a> Program Sedekah
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="<?= base_url('points/redeem') ?>" class="btn btn-outline-orange">
                                        <i class="fas fa-ticket-alt mr-2"></i> Pilih Jenis Poin
                                    </a>
                                    <button type="submit" class="btn-download">
                                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card bg-light h-100">
                                <div class="card-header bg-gradient-orange text-white">
                                    <i class="fas fa-info-circle mr-2"></i> Informasi Pendaftaran
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Persyaratan Poin</h6>
                                        <ul>
                                            <li>Anda harus memiliki minimal 1 poin untuk mendaftarkan member baru</li>
                                            <li>Poin bisa berupa poin reguler (berbayar) atau poin kosong (gratis)</li>
                                            <li>Poin yang digunakan untuk pendaftaran akan diredem dan tidak dapat digunakan kembali</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Perbedaan Poin Reguler dan Poin Kosong</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Poin Reguler</th>
                                                        <th>Poin Kosong</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Biaya</td>
                                                        <td>Rp 100.000</td>
                                                        <td>Gratis</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bonus untuk Upline</td>
                                                        <td>Ya</td>
                                                        <td>Tidak</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sumber</td>
                                                        <td>Dibeli</td>
                                                        <td>Diberikan oleh Admin</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Masa Berlaku</td>
                                                        <td>Tidak terbatas</td>
                                                        <td>Terbatas</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Untuk mendaftarkan member baru, silakan pilih jenis poin terlebih dahulu dengan klik tombol "Pilih Jenis Poin".
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
