<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Daftar Member']);
$this->load->view('templates/admin/sidebar');
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Daftar Member</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item active">Daftar Member</li>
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
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Data Member</h3>
                                <a href="<?= base_url('admin/create-member') ?>" class="btn btn-light btn-sm">
                                    <i class="fas fa-user-plus mr-1"></i> Tambah Member
                                </a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="membersTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Nama Lengkap</th>
                                        <th>Nomor Telepon</th>
                                        <th>Akun Dana</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td><?= $member['id_user'] ?></td>
                                        <td><?= $member['username'] ?></td>
                                        <td><?= $member['full_name'] ?></td>
                                        <td><?= $member['phone'] ?></td>
                                        <td><?= $member['dana_account'] ?></td>
                                        <td><?= date('d-m-Y', strtotime($member['created_at'])) ?></td>
                                        <td>
                                            <?php if ($member['is_active']): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Tidak Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?= base_url('member/profile/'.$member['id_user']) ?>" class="btn btn-info btn-sm" title="Lihat Profil">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('admin/edit-member/'.$member['id_user']) ?>" class="btn btn-warning btn-sm" title="Edit Member">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-sm delete-member" 
                                                        data-id="<?= $member['id_user'] ?>" 
                                                        data-username="<?= $member['username'] ?>"
                                                        title="Hapus Member">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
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
                                    Menampilkan <?= count($members) ?> dari <?= $total_rows ?> member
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
        $('#membersTable').DataTable({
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
        
        // Handler untuk tombol hapus
        $('.delete-member').click(function() {
            var memberId = $(this).data('id');
            var username = $(this).data('username');
            
            handleSoftDelete(
                '<?= base_url("admin/delete-member/") ?>' + memberId,
                'member @' + username,
                'Member berhasil dihapus dan diarsipkan'
            );
        });
    });
</script>
