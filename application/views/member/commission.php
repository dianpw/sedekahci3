<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'commission';
$this->load->view('templates/header', ['title' => 'Penghasilan']);
?>
            <!-- Commission Details -->
            <div class="card-section">
                <div class="card-header">
                    Rincian Penghasilan Harian
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="info-box bg-light mb-3">
                                <div class="info-box-icon bg-gradient-orange text-white">
                                    <i class="fas fa-level-up-alt"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text font-weight-bold">Level 1</div>
                                    <div class="info-box-number"><?= number_format($stats['level1'] ?? 0) ?> Anggota aktif</div>
                                    <div class="info-box-more">Omset: Rp <?= number_format(($stats['level1'] ?? 0) * 25000) ?> (<?= number_format($stats['level1'] ?? 0) ?> × Rp 25.000)</div>
                                </div>
                            </div>
                            
                            <div class="info-box bg-light mb-3">
                                <div class="info-box-icon bg-gradient-blue text-white">
                                    <i class="fas fa-level-up-alt"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text font-weight-bold">Level 2</div>
                                    <div class="info-box-number"><?= number_format($stats['level2'] ?? 0) ?> Anggota aktif</div>
                                    <div class="info-box-more">Omset: Rp <?= number_format(($stats['level2'] ?? 0) * 25000) ?> (<?= number_format($stats['level2'] ?? 0) ?> × Rp 25.000)</div>
                                </div>
                            </div>
                            
                            <div class="info-box bg-light mb-3">
                                <div class="info-box-icon bg-gradient-purple text-white">
                                    <i class="fas fa-level-up-alt"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text font-weight-bold">Level 3</div>
                                    <div class="info-box-number"><?= number_format($stats['level3'] ?? 0) ?> Anggota aktif</div>
                                    <div class="info-box-more">Omset: Rp <?= number_format(($stats['level3'] ?? 0) * 25000) ?> (<?= number_format($stats['level3'] ?? 0) ?> × Rp 25.000)</div>
                                </div>
                            </div>
                            
                            <div class="info-box bg-light">
                                <div class="info-box-icon bg-gradient-red text-white">
                                    <i class="fas fa-level-up-alt"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text font-weight-bold">Level 4</div>
                                    <div class="info-box-number"><?= number_format($stats['level4'] ?? 0) ?> Anggota aktif</div>
                                    <div class="info-box-more">Omset: Rp <?= number_format(($stats['level4'] ?? 0) * 10000) ?> (<?= number_format($stats['level4'] ?? 0) ?> × Rp 10.000)</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-gradient-orange text-white mb-4" style="border-radius: 12px; overflow: hidden;">
                                <div class="card-body p-3">
                                    <div class="text-center mb-2">
                                        <div class="h5 text-white-50">Total Penghasilan Hari Ini</div>
                                        <div class="h3 font-weight-bold">Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card bg-light" style="border-radius: 12px; overflow: hidden;">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Total Anggota Langsung</span>
                                        <span class="font-weight-bold"><?= number_format($stats['level1'] ?? 0) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Total Jaringan Aktif</span>
                                        <span class="font-weight-bold"><?= number_format(($stats['level1'] ?? 0) + ($stats['level2'] ?? 0) + ($stats['level3'] ?? 0) + ($stats['level4'] ?? 0)) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Omset Keseluruhan</span>
                                        <span class="font-weight-bold">Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?></span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span class="font-weight-bold">Total:</span>
                                        <span class="font-weight-bold text-orange">Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mt-4" style="border-radius: 12px; overflow: hidden;">
                                <div class="card-header bg-gradient-orange text-white font-weight-bold">
                                    Info Program
                                </div>
                                <div class="card-body p-3">
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Biaya Gabung: Rp 100.000 (1 pin)</div>
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Admin Fee: Rp 15.000</div>
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Bonus Level 1-3: Rp 25.000</div>
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Bonus Level 4: Rp 10.000</div>
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Minimal Penarikan: Rp 50.000</div>
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Penarikan: Via Dana (Harian)</div>
                                    <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Sistem: Matahari Unlimited Titik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Transactions -->
            <div class="card-section">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Riwayat Transaksi Terbaru</span>
                    <a href="<?= base_url('commission/history') ?>" class="text-white text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tipe Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_transactions)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-exclamation-circle text-warning mr-2"></i> Tidak ada transaksi terbaru
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($recent_transactions as $transaction): ?>
                                <tr>
                                    <td>
                                        <?php if ($transaction['transaction_type'] == 'registration'): ?>
                                            <span class="d-flex align-items-center">
                                                <i class="fas fa-user-plus text-success mr-2"></i> Pendaftaran
                                            </span>
                                        <?php elseif ($transaction['transaction_type'] == 'withdrawal'): ?>
                                            <span class="d-flex align-items-center">
                                                <i class="fas fa-wallet text-info mr-2"></i> Penarikan
                                            </span>
                                        <?php else: ?>
                                            <span class="d-flex align-items-center">
                                                <i class="fas fa-percentage text-warning mr-2"></i> Komisi Level <?= $transaction['level'] ?? 'N/A' ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($transaction['created_at'] ?? date('Y-m-d'))) ?></td>
                                    <td class="font-weight-bold">Rp <?= number_format($transaction['amount'] ?? 0) ?></td>
                                    <td>
                                        <span class="badge <?= $transaction['status'] == 'success' ? 'bg-success' : ($transaction['status'] == 'pending' ? 'bg-warning' : 'bg-danger') ?>">
                                            <?= ucfirst($transaction['status'] ?? 'unknown') ?>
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
