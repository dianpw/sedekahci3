<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Dashboard Admin']);
$this->load->view('templates/admin/sidebar');
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard Admin</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Member</span>
                            <span class="info-box-number"><?= number_format($daily_report['total_members']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-user-plus"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Registrasi Hari Ini</span>
                            <span class="info-box-number"><?= number_format($daily_report['new_registrations']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-wallet"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pendapatan Hari Ini</span>
                            <span class="info-box-number">Rp <?= number_format($daily_report['total_income']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Penarikan Hari Ini</span>
                            <span class="info-box-number">Rp <?= number_format($daily_report['total_withdrawals']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Statistik Jaringan</h3>
                        </div>
                        <div class="card-body">
                            <div class="chart">
                                <canvas id="networkChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Komisi</h3>
                        </div>
                        <div class="card-body">
                            <div class="info-box bg-light">
                                <span class="info-box-icon" style="background-color: #ffcc80;"><i class="fas fa-level-up-alt" style="color: #e65100;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 1</span>
                                    <span class="info-box-number"><?= number_format($network_report['level1']) ?> Member</span>
                                    <span class="info-box-more">Omset: Rp <?= number_format($network_report['omset_per_level'][0]['total'] ?? 0) ?></span>
                                </div>
                            </div>
                            <div class="info-box bg-light">
                                <span class="info-box-icon" style="background-color: #ffab40;"><i class="fas fa-level-up-alt" style="color: #ef6c00;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 2</span>
                                    <span class="info-box-number"><?= number_format($network_report['level2']) ?> Member</span>
                                    <span class="info-box-more">Omset: Rp <?= number_format($network_report['omset_per_level'][1]['total'] ?? 0) ?></span>
                                </div>
                            </div>
                            <div class="info-box bg-light">
                                <span class="info-box-icon" style="background-color: #ffa000;"><i class="fas fa-level-up-alt" style="color: #ff9800;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 3</span>
                                    <span class="info-box-number"><?= number_format($network_report['level3']) ?> Member</span>
                                    <span class="info-box-more">Omset: Rp <?= number_format($network_report['omset_per_level'][2]['total'] ?? 0) ?></span>
                                </div>
                            </div>
                            <div class="info-box bg-light">
                                <span class="info-box-icon" style="background-color: #ff8f00;"><i class="fas fa-level-up-alt" style="color: #ff6f00;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Level 4</span>
                                    <span class="info-box-number"><?= number_format($network_report['level4']) ?> Member</span>
                                    <span class="info-box-more">Omset: Rp <?= number_format($network_report['omset_per_level'][3]['total'] ?? 0) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent transactions -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header" style="background-color: #e67e22; color: white;">
							<h3 class="card-title">Transaksi Terbaru</h3>
						</div>
						<div class="card-body">
							<?php if (empty($recent_transactions)): ?>
							<div class="text-center p-4">
								<i class="fas fa-exclamation-circle" style="font-size: 2rem; color: #e67e22;"></i>
								<p class="mt-2">Tidak ada transaksi terbaru.</p>
							</div>
							<?php else: ?>
							<table id="recentTransactions" class="table table-bordered table-hover">
								<thead>
									<tr>
										<th>Tanggal</th>
										<th>Username</th>
										<th>Tipe Transaksi</th>
										<th>Jumlah</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($recent_transactions as $transaction): ?>
									<tr>
										<td><?= date('d-m-Y H:i', strtotime($transaction['created_at'])) ?></td>
										<td><?= $transaction['username'] ?></td>
										<td>
											<?php if ($transaction['transaction_type'] == 'registration'): ?>
												<span class="badge bg-success">Pendaftaran</span>
											<?php elseif ($transaction['transaction_type'] == 'withdrawal'): ?>
												<span class="badge bg-info">Penarikan</span>
											<?php else: ?>
												<span class="badge bg-warning">Komisi</span>
											<?php endif; ?>
										</td>
										<td>Rp <?= number_format($transaction['amount']) ?></td>
										<td>
											<?php if ($transaction['status'] == 'success'): ?>
												<span class="badge bg-success">Sukses</span>
											<?php elseif ($transaction['status'] == 'pending'): ?>
												<span class="badge bg-warning">Pending</span>
											<?php else: ?>
												<span class="badge bg-danger">Gagal</span>
											<?php endif; ?>
										</td>
									</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
        </div>
    </section>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
    $(function () {
        // Network chart
        var networkChartCanvas = $('#networkChart').get(0).getContext('2d');
        var networkChart = new Chart(networkChartCanvas, {
            type: 'bar',
             {
                labels: ['Level 1', 'Level 2', 'Level 3', 'Level 4'],
                datasets: [{
                    label: 'Jumlah Member',
                    backgroundColor: ['#ffcc80', '#ffab40', '#ffa000', '#ff8f00'],
                    borderColor: ['#ff9900', '#e68a00', '#cc7a00', '#b36b00'],
                     [
                        <?= $network_report['level1'] ?? 0 ?>,
                        <?= $network_report['level2'] ?? 0 ?>,
                        <?= $network_report['level3'] ?? 0 ?>,
                        <?= $network_report['level4'] ?? 0 ?>
                    ]
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: true,
                        },
                        ticks: {
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false
                        }
                    }]
                }
            }
        });
        
        // DataTables
        $('#recentTransactions').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "url": "<?= base_url('assets/plugins/datatables/Indonesian.json') ?>"
            }
        });
    });
</script>
