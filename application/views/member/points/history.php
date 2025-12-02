<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'point';
$this->load->view('templates/header', ['title' => 'Riwayat Transaksi Poin']);
?>
            <!-- Points History -->
            <div class="card-section">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Riwayat Transaksi Poin</span>
                    <a href="<?= base_url('points') ?>" class="text-white text-decoration-none">Kembali ke Saldo</a>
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
                    
                    <?php if (!empty($point_transactions) && $total_rows > $config['per_page']): ?>
                    <div class="card-footer d-flex justify-content-center">
                        <?= $pagination ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Points Summary -->
            <div class="card-section">
                <div class="card-header">
                    Ringkasan Transaksi
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-orange text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold">0</div>
                                        <div class="small">Penerimaan</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Rp 0</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-red text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-arrow-up"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold">0</div>
                                        <div class="small">Pengiriman</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Rp 0</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-blue text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold">0</div>
                                        <div class="small">Redeem</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Rp 0</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-purple text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-gift"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold">0</div>
                                        <div class="small">Pemberian</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Rp 0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
