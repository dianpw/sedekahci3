<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/header', ['title' => 'Hapus Member']);
$this->load->view('templates/admin/sidebar');
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Hapus Member</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/members') ?>">Daftar Member</a></li>
                        <li class="breadcrumb-item active">Hapus Member</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="card">
                        <div class="card-header" style="background-color: #e67e22; color: white;">
                            <h3 class="card-title">Konfirmasi Penghapusan Member</h3>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="fas fa-exclamation-triangle" style="font-size: 5rem; color: #e67e22;"></i>
                            </div>
                            
                            <p class="text-center">
                                Apakah Anda yakin ingin menghapus member berikut?
                            </p>
                            
                            <div class="card bg-light mb-4">
                                <div class="card-body text-center">
                                    <h4><?= $member['full_name'] ?></h4>
                                    <p class="text-muted">@<?= $member['username'] ?></p>
                                    <p>Nomor Telepon: <?= $member['phone'] ?></p>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle mr-2"></i> 
                                Penghapusan member ini akan dilakukan dengan soft delete. Data akan diarsipkan dan tidak dapat dikembalikan.
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <form action="<?= base_url('admin/delete-member/'.$member['id_user']) ?>" method="post">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash mr-2"></i> Hapus Member
                                </button>
                                <a href="<?= base_url('admin/members') ?>" class="btn btn-default">
                                    <i class="fas fa-times mr-2"></i> Batal
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $this->load->view('templates/footer'); ?>
