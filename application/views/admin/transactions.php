<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Riwayat Transaksi']);
$this->load->view('templates/admin/sidebar');
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Riwayat Transaksi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item active">Riwayat Transaksi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Data Transaksi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="transactionsTable" class="table table-bordered table-hover">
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
                                    <?php foreach ($transactions as $transaction): ?>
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
                                            <button class="btn btn-info btn-sm view-transaction" 
                                                    data-id="<?= $transaction['id_transaction'] ?>"
                                                    data-username="<?= $transaction['username'] ?>"
                                                    data-amount="<?= $transaction['amount'] ?>"
                                                    data-type="<?= $transaction['transaction_type'] ?>"
                                                    data-status="<?= $transaction['status'] ?>"
                                                    data-created="<?= date('d-m-Y H:i', strtotime($transaction['created_at'])) ?>"
                                                    data-description="<?= htmlspecialchars($transaction['description']) ?>">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <div>
                                    Menampilkan <?= count($transactions) ?> dari <?= $total_rows ?> transaksi
                                </div>
                                <div>
                                    <?= $pagination ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $this->load->view('templates/footer'); ?>

<script>
    $(function() {
        // Inisialisasi DataTables
        $('#transactionsTable').DataTable({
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
        
        // Handler untuk tombol detail transaksi
        $('.view-transaction').click(function() {
            var transaction = $(this).data();
            
            var statusBadge = '';
            if (transaction.status == 'success') {
                statusBadge = '<span class="badge bg-success">Sukses</span>';
            } else if (transaction.status == 'pending') {
                statusBadge = '<span class="badge bg-warning">Pending</span>';
            } else {
                statusBadge = '<span class="badge bg-danger">Gagal</span>';
            }
            
            var typeText = '';
            if (transaction.type == 'registration') {
                typeText = '<span class="badge bg-success">Pendaftaran</span>';
            } else if (transaction.type == 'withdrawal') {
                typeText = '<span class="badge bg-info">Penarikan</span>';
            } else {
                typeText = '<span class="badge bg-warning">Komisi</span>';
            }
            
            Swal.fire({
                title: 'Detail Transaksi',
                html: '<div class="text-left">' +
                      '<p><strong>ID Transaksi:</strong> ' + transaction.id + '</p>' +
                      '<p><strong>Username:</strong> ' + transaction.username + '</p>' +
                      '<p><strong>Tanggal:</strong> ' + transaction.created + '</p>' +
                      '<p><strong>Tipe:</strong> ' + typeText + '</p>' +
                      '<p><strong>Jumlah:</strong> Rp ' + new Intl.NumberFormat('id-ID').format(transaction.amount) + '</p>' +
                      '<p><strong>Status:</strong> ' + statusBadge + '</p>' +
                      '<p><strong>Deskripsi:</strong><br>' + transaction.description + '</p>' +
                      '</div>',
                icon: 'info',
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'swal2-custom-width'
                }
            });
        });
    });
</script>

<style>
    .swal2-custom-width {
        width: 500px !important;
    }
</style>
