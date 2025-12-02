<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'withdraw';
$this->load->view('templates/header', ['title' => 'Penarikan']);
?>
            <!-- Withdrawal Request -->
            <div class="card-section">
                <div class="card-header">
                    Permintaan Penarikan
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="d-inline-block bg-gradient-orange text-white p-3 rounded-circle mb-3">
                            <i class="fas fa-wallet" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="mb-2">Saldo Tersedia</h3>
                        <h2 class="font-weight-bold">Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?></h2>
                        <p class="text-muted">Minimum penarikan: Rp 50.000</p>
                    </div>
                    
                    <div class="alert alert-warning d-flex align-items-center mb-4">
                        <i class="fas fa-exclamation-triangle mr-2" style="font-size: 1.5rem;"></i>
                        <div>
                            <strong>Informasi Penting</strong><br>
                            Penarikan akan diproses otomatis setiap hari melalui akun Dana Anda. Pastikan informasi akun Dana Anda sudah terdaftar dengan benar.
                        </div>
                    </div>
                    
                    <form action="<?= base_url('withdraw/process') ?>" method="post">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        
                        <div class="mb-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="fas fa-wallet mr-2"></i> Metode Penarikan
                            </label>
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-gradient-blue text-white p-2 rounded mr-3">
                                    <i class="fab fa-dyalog" style="font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">DANA</div>
                                    <div class="text-muted"><?= $user['dana_account'] ?? 'dana@contoh.com' ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="fas fa-money-bill-wave mr-2"></i> Jumlah Penarikan
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control form-control-lg" value="<?= ($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000) ?>" readonly>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-block bg-gradient-orange text-white py-3 font-weight-bold">
                            <i class="fas fa-paper-plane mr-2"></i> Ajukan Penarikan
                        </button>
                    </form>
                    
                    <div class="text-center mt-4 text-muted">
                        <i class="fas fa-clock mr-1"></i> Penarikan akan diproses dalam 24 jam kerja
                    </div>
                </div>
            </div>
            
            <!-- Withdrawal History -->
            <div class="card-section">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Riwayat Penarikan</span>
                    <a href="<?= base_url('withdraw/history') ?>" class="text-white text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Metode</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Simulasi riwayat penarikan
                                $withdraw_history = [
                                    ['date' => date('Y-m-d', strtotime('-1 day')), 'amount' => 100000, 'status' => 'success', 'method' => 'DANA'],
                                    ['date' => date('Y-m-d', strtotime('-3 days')), 'amount' => 75000, 'status' => 'success', 'method' => 'DANA'],
                                    ['date' => date('Y-m-d', strtotime('-5 days')), 'amount' => 50000, 'status' => 'success', 'method' => 'DANA'],
                                ];
                                ?>
                                <?php if (empty($withdraw_history)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-exclamation-circle text-warning mr-2"></i> Tidak ada riwayat penarikan
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($withdraw_history as $history): ?>
                                <tr>
                                    <td><?= date('d-m-Y', strtotime($history['date'])) ?></td>
                                    <td class="font-weight-bold">Rp <?= number_format($history['amount']) ?></td>
                                    <td>
                                        <span class="badge <?= $history['status'] == 'success' ? 'bg-success' : ($history['status'] == 'pending' ? 'bg-warning' : 'bg-danger') ?>">
                                            <?= ucfirst($history['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="d-flex align-items-center">
                                            <i class="fab fa-dyalog mr-2" style="color: #1b71d2;"></i> <?= $history['method'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
