<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Tambah Member Baru']);
$this->load->view('templates/admin/sidebar');
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Member Baru</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/members') ?>">Daftar Member</a></li>
                        <li class="breadcrumb-item active">Tambah Member</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Form Pendaftaran Member Baru</h3>
                        </div>
                        <form action="<?= base_url('admin/process-create-member') ?>" method="post" class="ajax-form">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="full_name">Nama Lengkap</label>
                                    <input type="text" name="full_name" class="form-control" id="full_name" placeholder="Masukkan nama lengkap" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone">Nomor Telepon</label>
                                    <input type="tel" name="phone" class="form-control" id="phone" placeholder="Masukkan nomor telepon" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan email" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="dana_account">Akun Dana</label>
                                    <input type="text" name="dana_account" class="form-control" id="dana_account" placeholder="Masukkan nomor akun Dana" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password" required minlength="6">
                                </div>
                                
                                <div class="form-group">
									<label for="sponsor_id">Sponsor</label>
									<select name="sponsor_id" class="form-control" id="sponsor_id">
										<option value="">-- Pilih Sponsor --</option>
										<?php if (!empty($sponsors)): ?>
											<?php foreach ($sponsors as $sponsor): ?>
											<option value="<?= $sponsor['id_user'] ?>">
												<?= $sponsor['username'] ?> - <?= $sponsor['full_name'] ?>
											</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option disabled>Tidak ada sponsor tersedia</option>
										<?php endif; ?>
									</select>
									<small class="form-text text-muted">Jika tidak dipilih, member akan langsung dibawah admin</small>
								</div>
                                
                                <div class="callout callout-info">
                                    <h5>Informasi Pendaftaran</h5>
                                    <p>Member baru akan dikenakan biaya pendaftaran sebesar <strong>Rp 100.000</strong>.</p>
                                    <p>Sebagai sponsor, Anda akan mendapatkan komisi sebesar <strong>Rp 25.000</strong> ketika member baru melakukan pembayaran pendaftaran.</p>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-orange">Daftarkan Member</button>
                                <a href="<?= base_url('admin/members') ?>" class="btn btn-default">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Struktur Komisi</h3>
                        </div>
                        <div class="card-body">
                            <div class="info-box bg-light mb-3">
                                <span class="info-box-icon" style="background-color: #ffcc80;"><i class="fas fa-level-up-alt" style="color: #e65100;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 1</span>
                                    <span class="info-box-number">Rp 25.000</span>
                                    <span class="info-box-more">Sponsor langsung</span>
                                </div>
                            </div>
                            <div class="info-box bg-light mb-3">
                                <span class="info-box-icon" style="background-color: #ffab40;"><i class="fas fa-level-up-alt" style="color: #ef6c00;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 2</span>
                                    <span class="info-box-number">Rp 25.000</span>
                                    <span class="info-box-more">Sponsor dari sponsor</span>
                                </div>
                            </div>
                            <div class="info-box bg-light mb-3">
                                <span class="info-box-icon" style="background-color: #ffa000;"><i class="fas fa-level-up-alt" style="color: #ff9800;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 3</span>
                                    <span class="info-box-number">Rp 25.000</span>
                                    <span class="info-box-more">Sponsor dari sponsor dari sponsor</span>
                                </div>
                            </div>
                            <div class="info-box bg-light">
                                <span class="info-box-icon" style="background-color: #ff8f00;"><i class="fas fa-level-up-alt" style="color: #ff6f00;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 4</span>
                                    <span class="info-box-number">Rp 10.000</span>
                                    <span class="info-box-more">Sponsor dari sponsor dari sponsor dari sponsor</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Sistem Matahari</h3>
                        </div>
                        <div class="card-body">
                            <p>Sistem matahari adalah sistem jaringan dengan <strong>unlimited titik</strong>, yang berarti Anda dapat merekrut member sebanyak-banyaknya tanpa batas.</p>
                            <p>Setiap member yang Anda daftarkan akan menjadi bagian dari jaringan Anda dan menghasilkan komisi hingga 4 level.</p>
                            <div class="text-center">
                                <img src="<?= base_url('assets/dist/img/sun-system.png') ?>" class="img-fluid" alt="Sistem Matahari">
                                <small class="text-muted">Ilustrasi sistem matahari (unlimited titik)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $this->load->view('templates/footer'); ?>
