<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'profile';
$this->load->view('templates/header', ['title' => 'Profil Saya']);
?>
            <!-- Profile Section -->
            <div class="card-section">
                <div class="card-header">
                    Profil Saya
                </div>
                <div class="card-body p-4">
                    <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <form action="<?= base_url('member/update_profile') ?>" method="post">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" name="full_name" class="form-control" placeholder="Masukkan nama lengkap" value="<?= $user['full_name'] ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-at"></i>
                                        </span>
                                        <input type="text" class="form-control" value="<?= $user['username'] ?>" disabled>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-phone"></i>
                                        </span>
                                        <input type="tel" name="phone" class="form-control" placeholder="Contoh: 081234567890" value="<?= $user['phone'] ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="<?= $user['email'] ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Akun Dana</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-wallet"></i>
                                        </span>
                                        <input type="text" name="dana_account" class="form-control" placeholder="Contoh: 081234567890" value="<?= $user['dana_account'] ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Password Baru (Opsional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                                    </div>
                                    <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-download">
                                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card bg-light h-100">
                                <div class="card-header bg-gradient-orange text-white">
                                    <i class="fas fa-info-circle mr-2"></i> Informasi Akun
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Saldo Poin</h6>
                                        <div class="info-box bg-white mb-3">
                                            <div class="info-box-icon bg-gradient-orange text-white">
                                                <i class="fas fa-coins"></i>
                                            </div>
                                            <div class="info-box-content">
                                                <div class="info-box-text">Total Poin</div>
                                                <div class="info-box-number"><?= number_format($point_status['total_points']) ?> Poin</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Statistik Jaringan</h6>
                                        <div class="info-box bg-white mb-3">
                                            <div class="info-box-icon bg-gradient-blue text-white">
                                                <i class="fas fa-users"></i>
                                            </div>
                                            <div class="info-box-content">
                                                <div class="info-box-text">Anggota Langsung</div>
                                                <div class="info-box-number"><?= isset($stats['direct_members']) ? $stats['direct_members'] : 0 ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="info-box bg-white mb-3">
                                            <div class="info-box-icon bg-gradient-purple text-white">
                                                <i class="fas fa-sitemap"></i>
                                            </div>
                                            <div class="info-box-content">
                                                <div class="info-box-text">Total Jaringan</div>
                                                <div class="info-box-number"><?= isset($stats['total_network']) ? $stats['total_network'] : 0 ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Total Penghasilan</h6>
                                        <div class="info-box bg-white mb-3">
                                            <div class="info-box-icon bg-gradient-green text-white">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <div class="info-box-content">
                                                <div class="info-box-text">Total Penghasilan</div>
                                                <div class="info-box-number">Rp <?= number_format(isset($user['total_earned']) ? $user['total_earned'] : 0) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
