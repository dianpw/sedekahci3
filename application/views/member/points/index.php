<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'point';
$this->load->view('templates/header', ['title' => 'Manajemen Poin']);
?>
            <!-- Points Balance -->
            <div class="card-section">
                <div class="card-header">
                    Saldo Poin Anda
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-gradient-orange text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title">Poin Reguler</h5>
                                            <p class="card-text" style="font-size: 1.8rem; font-weight: bold;"><?= number_format($point_status['points']) ?></p>
                                            <p class="mb-0">Rp <?= number_format($point_status['points'] * 100000) ?></p>
                                        </div>
                                        <i class="fas fa-coins" style="font-size: 2.5rem; opacity: 0.8;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card bg-gradient-purple text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title">Poin Kosong</h5>
                                            <p class="card-text" style="font-size: 1.8rem; font-weight: bold;"><?= number_format($point_status['empty_points']) ?></p>
                                            <p class="mb-0">
                                                <?php if ($point_status['empty_points_expiry']): ?>
                                                    Berlaku hingga: <?= date('d-m-Y H:i', strtotime($point_status['empty_points_expiry'])) ?>
                                                <?php else: ?>
                                                    Tidak ada poin kosong
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <i class="fas fa-gift" style="font-size: 2.5rem; opacity: 0.8;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?= base_url('points/transfer') ?>" class="btn btn-lg bg-gradient-blue text-white px-4 py-3">
                            <i class="fas fa-exchange-alt mr-2"></i> Transfer Poin
                        </a>
                        <a href="<?= base_url('points/history') ?>" class="btn btn-lg bg-gradient-green text-white px-4 py-3">
                            <i class="fas fa-history mr-2"></i> Riwayat Transaksi
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Points Transfer -->
            <div class="card-section">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Transfer Poin</span>
                    <a href="<?= base_url('points/transfer') ?>" class="text-white text-decoration-none">Lakukan Transfer</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Transaksi</th>
                                    <th>Poin</th>
                                    <th>Penerima/Pengirim</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($point_transactions)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-exclamation-circle text-warning mr-2"></i> Tidak ada riwayat transaksi
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($point_transactions as $transaction): ?>
                                <tr>
                                    <td><?= date('d-m-Y H:i', strtotime($transaction['created_at'])) ?></td>
                                    <td>
                                        <?php 
                                        switch ($transaction['transaction_type']) {
                                            case 'transfer_in':
                                                echo '<span class="d-flex align-items-center"><i class="fas fa-arrow-down text-success mr-2"></i> Penerimaan Poin</span>';
                                                break;
                                            case 'transfer_out':
                                                echo '<span class="d-flex align-items-center"><i class="fas fa-arrow-up text-danger mr-2"></i> Pengiriman Poin</span>';
                                                break;
                                            case 'redeem':
                                                echo '<span class="d-flex align-items-center"><i class="fas fa-ticket-alt text-info mr-2"></i> Redeem Poin Reguler</span>';
                                                break;
                                            case 'redeem_empty':
                                                echo '<span class="d-flex align-items-center"><i class="fas fa-ticket-alt text-warning mr-2"></i> Redeem Poin Kosong</span>';
                                                break;
                                            case 'admin_grant':
                                                echo '<span class="d-flex align-items-center"><i class="fas fa-gift text-primary mr-2"></i> Pemberian Admin</span>';
                                                break;
                                            default:
                                                echo $transaction['transaction_type'];
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($transaction['points'] > 0): ?>
                                            <span class="badge bg-gradient-orange px-3 py-2"><?= $transaction['points'] ?> Poin Reguler</span>
                                        <?php endif; ?>
                                        <?php if ($transaction['empty_points'] > 0): ?>
                                            <span class="badge bg-gradient-purple px-3 py-2 mt-1 d-block"><?= $transaction['empty_points'] ?> Poin Kosong</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($transaction['transaction_type'] == 'transfer_in' || $transaction['transaction_type'] == 'admin_grant'): ?>
                                            <?= $this->UserModel->get_username_by_id($transaction['target_user_id']) ?>
                                        <?php elseif ($transaction['transaction_type'] == 'transfer_out'): ?>
                                            <?= $this->UserModel->get_username_by_id($transaction['target_user_id']) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success px-3 py-2">
                                            <?= ucfirst($transaction['status']) ?>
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
