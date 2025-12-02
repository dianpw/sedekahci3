<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Laporan']);
$this->load->view('templates/admin/sidebar');
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Laporan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item active">Laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <!-- Report filters -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="reportFilterForm" action="<?= base_url('admin/generate-monthly-report') ?>" method="post">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tahun</label>
                                            <select name="year" class="form-control">
                                                <?php for ($year = date('Y'); $year >= 2020; $year--): ?>
                                                <option value="<?= $year ?>" <?= $year == date('Y') ? 'selected' : '' ?>><?= $year ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Bulan</label>
                                            <select name="month" class="form-control">
                                                <?php 
                                                $months = [
                                                    '01' => 'Januari',
                                                    '02' => 'Februari',
                                                    '03' => 'Maret',
                                                    '04' => 'April',
                                                    '05' => 'Mei',
                                                    '06' => 'Juni',
                                                    '07' => 'Juli',
                                                    '08' => 'Agustus',
                                                    '09' => 'September',
                                                    '10' => 'Oktober',
                                                    '11' => 'November',
                                                    '12' => 'Desember'
                                                ];
                                                ?>
                                                <?php foreach ($months as $num => $name): ?>
                                                <option value="<?= $num ?>" <?= $num == date('m') ? 'selected' : '' ?>><?= $name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group" style="padding-top: 32px;">
                                            <button type="submit" class="btn btn-orange btn-block">
                                                <i class="fas fa-file-export mr-2"></i>Ekspor Laporan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Report stats -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-user-plus"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Member Baru</span>
                            <span class="info-box-number"><?= number_format($monthly_report['new_members']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-wallet"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pendapatan</span>
                            <span class="info-box-number">Rp <?= number_format($monthly_report['total_income']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Penarikan</span>
                            <span class="info-box-number">Rp <?= number_format($monthly_report['total_withdrawals']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3" style="border-top: 4px solid #e67e22;">
                        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-chart-line"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Komisi</span>
                            <span class="info-box-number">Rp <?= number_format($monthly_report['total_commissions']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Statistik Bulanan</h3>
                        </div>
                        <div class="card-body">
                            <div class="chart">
                                <canvas id="monthlyChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Statistik Jaringan</h3>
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
            
            <!-- Transaction report -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Laporan Transaksi Bulanan</h3>
                        </div>
                        <div class="card-body">
                            <table id="transactionReport" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Username</th>
                                        <th>Nama Lengkap</th>
                                        <th>Tipe Transaksi</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($transaction_report)): ?>
										<?php foreach ($transaction_report as $transaction): ?>
										<tr>
											<td><?= date('d-m-Y H:i', strtotime($transaction['created_at'])) ?></td>
											<td><?= $transaction['username'] ?></td>
											<td><?= $transaction['full_name'] ?></td>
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
											<td>
												<button class="btn btn-sm btn-info view-detail" 
														data-id="<?= $transaction['id_transaction'] ?>">
													<i class="fas fa-eye"></i> Detail
												</button>
											</td>
										</tr>
										<?php endforeach; ?>
									<?php else: ?>
										<tr>
											<td colspan="7" class="text-center">Tidak ada transaksi pada bulan ini</td>
										</tr>
									<?php endif; ?>
                                </tbody>
                            </table>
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
        // Monthly chart
        var monthlyChartCanvas = $('#monthlyChart').get(0).getContext('2d');
        var monthlyChart = new Chart(monthlyChartCanvas, {
            type: 'line',
            data: {
                labels: ['Level 1', 'Level 2', 'Level 3', 'Level 4'],
                datasets: [{
                    label: 'Jumlah Member',
                    backgroundColor: 'rgba(230, 126, 34, 0.1)',
                    borderColor: '#e67e22',
                    pointBackgroundColor: '#e67e22',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#e67e22',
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
        $('#transactionReport').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            "language": {
                "url": "<?= base_url('assets/plugins/datatables/Indonesian.json') ?>"
            }
        });
        
        // View detail button click
        $('.view-detail').click(function() {
            var transactionId = $(this).data('id');
            
            // In a real implementation, this would fetch transaction details via AJAX
            Swal.fire({
                title: 'Detail Transaksi',
                html: '<p><strong>ID Transaksi:</strong> ' + transactionId + '</p>' +
                      '<p><strong>Tipe:</strong> Pendaftaran</p>' +
                      '<p><strong>Jumlah:</strong> Rp 100.000</p>' +
                      '<p><strong>Status:</strong> <span class="badge bg-success">Sukses</span></p>' +
                      '<p><strong>Waktu:</strong> 15-09-2023 10:30:45</p>',
                icon: 'info',
                confirmButtonText: 'Tutup'
            });
        });
    });
</script>
