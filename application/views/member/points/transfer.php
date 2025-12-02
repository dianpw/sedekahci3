<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'point';
$this->load->view('templates/header', ['title' => 'Transfer Poin']);
?>
            <!-- Points Transfer -->
            <div class="card-section">
                <div class="card-header">
                    Transfer Poin
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <?php if (isset($point_status)): ?>
                            <div class="info-box bg-light mb-4">
                                <div class="info-box-icon bg-gradient-orange text-white">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text">Saldo Poin Anda</div>
                                    <?php if ($this->session->userdata('role') == 'admin'): ?>
                                    <div class="info-box-number">UNLIMITED</div>
                                    <div class="info-box-more">Admin memiliki saldo poin tidak terbatas</div>
                                    <?php else: ?>
                                    <div class="info-box-number"><?= number_format($point_status['total_points']) ?> Poin</div>
                                    <div class="info-box-more">Rp <?= number_format($point_status['total_points'] * 100000) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php 
                            // Cek apakah poin cukup untuk transfer (kecuali admin)
                            $is_admin = $this->session->userdata('role') == 'admin';
                            $is_points_available = $is_admin || ($point_status['total_points'] >= 1);
                            ?>
                            
                            <?php if (!$is_points_available && !$is_admin): ?>
                            <div class="alert alert-warning mb-4">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Anda tidak memiliki poin yang cukup untuk melakukan transfer. Minimal 1 poin diperlukan untuk transfer.
                            </div>
                            <?php endif; ?>
                            <?php else: ?>
                            <div class="info-box bg-light mb-4">
                                <div class="info-box-icon bg-gradient-orange text-white">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text">Saldo Poin Anda</div>
                                    <div class="info-box-number">0 Poin</div>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning mb-4">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Anda tidak memiliki poin yang cukup untuk melakukan transfer. Minimal 1 poin diperlukan untuk transfer.
                            </div>
                            <?php 
                            // Set default status poin
                            $is_points_available = false;
                            $is_admin = false;
                            endif; 
                            ?>
                            
                            <form id="transferForm" action="<?= base_url('points/transfer') ?>" method="post">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <div class="mb-4">
                                    <label class="form-label">Username Tujuan</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" name="target_username" id="target_username" class="form-control" placeholder="Masukkan username tujuan" <?= !$is_points_available ? 'disabled' : '' ?> required>
                                    </div>
                                    <div class="form-text text-danger" id="usernameError" style="display: none;">Username tidak ditemukan</div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Jumlah Poin</label>
                                    <div class="input-group">
                                        <input type="number" name="points" id="points" class="form-control" placeholder="Masukkan jumlah poin" min="1" <?= !$is_points_available ? 'disabled' : '' ?> required>
                                        <span class="input-group-text">Poin</span>
                                    </div>
                                </div>

                                <?php if ($is_admin): ?>
                                <div class="mb-4">
                                    <label class="form-label">Jenis Poin</label>
                                    <div class="input-group">
                                        <select name="point_type" class="form-control" required>
                                            <option value="regular">Poin Reguler (Rp 100.000/poin)</option>
                                            <option value="empty">Poin Kosong (Gratis)</option>
                                        </select>
                                    </div>
                                    <div class="form-text">Poin kosong tidak akan menghasilkan bonus untuk upline</div>
                                </div>
                                <?php endif; ?>

                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control" placeholder="Masukkan password akun Anda" <?= !$is_points_available ? 'disabled' : '' ?> required>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-download" <?= !$is_points_available && !$is_admin ? 'disabled' : '' ?>>
                                        <i class="fas fa-paper-plane mr-2"></i> Kirim Poin
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card bg-light h-100">
                                <div class="card-header bg-gradient-orange text-white">
                                    <i class="fas fa-info-circle mr-2"></i> Informasi Transfer
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Cara Transfer Poin</h6>
                                        <ol>
                                            <li>Masukkan username tujuan dengan benar</li>
                                            <li>Masukkan jumlah poin yang akan ditransfer</li>
                                            <?php if ($is_admin): ?>
                                            <li>Pilih jenis poin (reguler atau kosong)</li>
                                            <?php endif; ?>
                                            <li>Masukkan password akun Anda untuk verifikasi</li>
                                            <li>Klik "Kirim Poin" untuk menyelesaikan transfer</li>
                                        </ol>
                                    </div>
                                    
                                     <div class="mb-3">
                                        <h6 class="font-weight-bold text-orange">Peraturan Transfer</h6>
                                        <ul>
                                            <li>Minimal transfer 1 poin</li>
                                            <?php if ($is_admin): ?>
                                            <li>Admin memiliki saldo poin tidak terbatas</li>
                                            <li>Admin dapat mentransfer poin reguler maupun poin kosong</li>
                                            <li>Poin kosong tidak akan menghasilkan bonus untuk upline</li>
                                            <?php else: ?>
                                            <li>Anda harus memiliki poin yang cukup untuk transfer</li>
                                            <?php endif; ?>
                                            <li>Transfer tidak dapat dibatalkan setelah dikonfirmasi</li>
                                            <li>Poin yang ditransfer langsung dapat digunakan oleh penerima</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        <?php if ($is_admin): ?>
                                            Sebagai admin, Anda dapat mentransfer poin reguler maupun poin kosong ke semua member.
                                        <?php elseif ($is_points_available): ?>
                                            Anda memiliki <?= $point_status['total_points'] ?> poin yang dapat ditransfer.
                                        <?php else: ?>
                                            Anda tidak memiliki poin yang cukup untuk melakukan transfer. Minimal 1 poin diperlukan.
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Modal Konfirmasi -->
            <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-gradient-orange text-white">
                            <h5 class="modal-title">Konfirmasi Transfer Poin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-4">
                                <i class="fas fa-exchange-alt" style="font-size: 3rem; color: #e67e22;"></i>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Username Tujuan</label>
                                <div class="form-control-plaintext font-weight-bold" id="confirmTargetUsername"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Jumlah Poin</label>
                                <div class="form-control-plaintext font-weight-bold" id="confirmPoints"></div>
                            </div>
                            
                            <?php if ($is_admin): ?>
                            <div class="mb-3">
                                <label class="form-label">Jenis Poin</label>
                                <div class="form-control-plaintext font-weight-bold" id="confirmPointType"></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!$is_admin): ?>
                            <div class="mb-3">
                                <label class="form-label">Saldo Poin Setelah Transfer</label>
                                <div class="form-control-plaintext font-weight-bold" id="confirmBalance"></div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Pastikan informasi di atas sudah benar sebelum melanjutkan transfer.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-orange" id="confirmTransferBtn">Lanjutkan Transfer</button>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>

<script>
    $(document).ready(function() {
        <?php if (isset($is_points_available) && !$is_points_available && !$is_admin): ?>
            // Tambahkan event listener untuk mencegah submit form jika poin tidak tersedia
            $('#transferForm').on('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Poin Tidak Tersedia',
                    text: 'Anda tidak memiliki poin yang cukup untuk melakukan transfer. Minimal 1 poin diperlukan.',
                    timer: 3000
                });
                return false;
            });
        <?php else: ?>
            $('#transferForm').on('submit', function(e) {
                e.preventDefault();
                
                const targetUsername = $('#target_username').val();
                const points = $('#points').val();
                const pointType = <?= $is_admin ? '$("select[name=\\\'point_type\\\']").val()' : '\'regular\'' ?>;
                
                // Validasi input
                if (!targetUsername || !points) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Username tujuan dan jumlah poin harus diisi',
                        timer: 3000
                    });
                    return;
                }
                
                // Cek username dan saldo
                $.ajax({
                    url: '<?= base_url('points/confirm_transfer') ?>',
                    type: 'POST',
                    data: {
                        target_username: targetUsername,
                        points: points
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        
                        if (data.status === 'error') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message,
                                timer: 3000
                            });
                            return;
                        }
                        
                        // Tampilkan modal konfirmasi
                        $('#confirmTargetUsername').text(data.target_user.username);
                        $('#confirmPoints').text(points + ' Poin');
                        
                        <?php if ($is_admin): ?>
                        const pointTypeText = pointType === 'regular' ? 'Reguler' : 'Kosong';
                        $('#confirmPointType').text(pointTypeText);
                        <?php endif; ?>
                        
                        <?php if (!$is_admin): ?>
                        $('#confirmBalance').text((data.current_points - points) + ' Poin');
                        <?php endif; ?>
                        
                        $('#confirmationModal').modal('show');
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat memproses permintaan',
                            timer: 3000
                        });
                    }
                });
            });
            
            $('#confirmTransferBtn').on('click', function() {
                $('#transferForm').off('submit').submit();
            });
        <?php endif; ?>
    });
</script>
