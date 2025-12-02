<?php
	defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Program Sedekah - Sistem Matahari Unlimited Titik">
    <title>Login | Program Sedekah</title>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= base_url('assets/dist/img/logo.png') ?>">
    
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/custom.css') ?>">
	<style>
		:root {
			--primary-color: #e67e22;
			--secondary-color: #d35400;
			--light-color: #fff5e6;
			--dark-color: #2c3e50;
			--success-color: #2ecc71;
			--warning-color: #f39c12;
			--danger-color: #e74c3c;
		}
		
		body {
			font-family: 'Poppins', sans-serif;
			background-color: #f8f9fa;
			color: #333;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}
		
		.main-header {
			background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
			color: white;
			padding: 1rem 0;
			box-shadow: 0 4px 6px rgba(0,0,0,0.1);
			margin-left: 0 !important;
		}
		
		.logo {
			font-weight: 700;
			font-size: 1.5rem;
			color: white;
			text-decoration: none;
		}
		
		.user-info {
			text-align: right;
		}
		
		.user-info .username {
			font-weight: 600;
			font-size: 1.1rem;
		}
		
		.user-info .user-id {
			font-size: 0.9rem;
			opacity: 0.9;
		}
		
		.main-nav {
			background-color: white;
			box-shadow: 0 2px 4px rgba(0,0,0,0.05);
		}
		
		.nav-item {
			text-align: center;
			padding: 0.75rem 0;
		}
		
		.nav-link {
			color: #777;
			font-weight: 500;
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 5px;
			transition: all 0.2s ease;
			border-radius: 8px;
			padding: 0.5rem;
		}
		
		.nav-link.active {
			background-color: var(--light-color);
			color: var(--primary-color);
			font-weight: 600;
		}
		
		.nav-link i {
			font-size: 1.2rem;
		}
		
		.content-area {
			padding: 1.5rem 0;
			flex: 1;
		}
		
		.card-section {
			background-color: white;
			border-radius: 16px;
			overflow: hidden;
			box-shadow: 0 4px 12px rgba(0,0,0,0.05);
			margin-bottom: 1.5rem;
		}
		
		.card-header {
			background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
			color: white;
			padding: 1rem 1.5rem;
			font-weight: 600;
			font-size: 1.1rem;
		}
		
		.stat-card {
			border-radius: 12px;
			overflow: hidden;
			box-shadow: 0 4px 8px rgba(0,0,0,0.08);
			transition: transform 0.2s ease;
		}
		
		.stat-card:hover {
			transform: translateY(-3px);
		}
		
		.stat-card .icon {
			width: 50px;
			height: 50px;
			border-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: center;
			margin-right: 12px;
		}
		
		.bg-gradient-orange {
			background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
		}
		
		.bg-gradient-blue {
			background: linear-gradient(135deg, #3498db, #2980b9);
		}
		
		.bg-gradient-green {
			background: linear-gradient(135deg, #2ecc71, #27ae60);
		}
		
		.bg-gradient-purple {
			background: linear-gradient(135deg, #9b59b6, #8e44ad);
		}
		
		.bg-gradient-red {
			background: linear-gradient(135deg, #e74c3c, #c0392b);
		}
		
		.network-diagram {
			position: relative;
			min-height: 300px;
			margin: 1.5rem 0;
		}
		
		.network-node {
			position: absolute;
			text-align: center;
			transition: all 0.3s ease;
		}
		
		.node-content {
			border-radius: 12px;
			padding: 8px;
			box-shadow: 0 2px 6px rgba(0,0,0,0.1);
		}
		
		.level-0-node {
			top: 0;
			left: 50%;
			transform: translateX(-50%);
		}
		
		.level-1-node {
			top: 80px;
		}
		
		.level-2-node {
			top: 160px;
		}
		
		.level-3-node {
			top: 240px;
		}
		
		.level-4-node {
			top: 320px;
		}
		
		.info-box {
			display: flex;
			align-items: center;
			padding: 1rem;
			border-radius: 12px;
			margin-bottom: 1rem;
			background-color: #f8f9fa;
		}
		
		.info-box-icon {
			width: 50px;
			height: 50px;
			border-radius: 10px;
			display: flex;
			align-items: center;
			justify-content: center;
			margin-right: 12px;
			font-size: 1.2rem;
		}
		
		.info-box-content {
			flex: 1;
		}
		
		.info-box-text {
			font-weight: 500;
			margin-bottom: 0.25rem;
		}
		
		.info-box-number {
			font-size: 1.2rem;
			font-weight: 600;
		}
		
		.info-box-more {
			font-size: 0.85rem;
			color: #666;
		}
		
		.network-legend {
			display: flex;
			justify-content: center;
			flex-wrap: wrap;
			margin: 1rem 0;
		}
		
		.legend-item {
			display: flex;
			align-items: center;
			margin: 0 10px;
			font-size: 0.9rem;
		}
		
		.legend-color {
			display: inline-block;
			width: 12px;
			height: 12px;
			border-radius: 50%;
			margin-right: 6px;
		}
		
		.table th {
			background-color: var(--light-color);
			font-weight: 600;
			color: var(--primary-color);
		}
		
		.table td, .table th {
			vertical-align: middle;
			padding: 0.75rem;
		}
		
		.badge-level {
			padding: 0.3rem 0.6rem;
			border-radius: 20px;
			font-weight: 500;
			font-size: 0.85rem;
		}
		
		.footer {
			background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
			color: white;
			padding: 1.2rem 0;
			margin-top: auto;
			text-align: center;
		}
		
		.footer h5 {
			font-weight: 600;
			margin-bottom: 0.5rem;
		}
		
		.footer p {
			opacity: 0.9;
			margin-bottom: 0;
			font-size: 0.9rem;
		}
		
		@media (max-width: 768px) {
			.user-info {
				text-align: left;
				margin-top: 0.5rem;
			}
			
			.main-nav {
				position: fixed;
				bottom: 0;
				left: 0;
				right: 0;
				z-index: 1000;
				box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
			}
			
			.nav-item {
				padding: 0.5rem 0;
			}
			
			.content-area {
				padding-bottom: 3.5rem;
			}
		}
	</style>
</head>
<body>
    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <a href="<?= base_url('dashboard') ?>" class="logo">
                        <i class="fas fa-sun me-2"></i> PROGRAM SEDEKAH
                    </a>
                </div>
                <div class="col-md-6 user-info" style="text-align: right;">
                    <div class="username"><?= date('l, d F Y') ?></div>
                    <div class="user-id"><?= date('H:i') ?> WIB</div>
                </div>
            </div>
        </div>
    </header>

	<div class="container pt-5 py-5 content-area align-items-center align-content-middle">
		<div class="row justify-content-center align-items-center align-content-middle">
			<div class="col-md-6" style="width:auto;">
				<div class="app-download-container">
					<div class="app-header">
						<div class="logo-container">
							<div class="logo">
								<i class="fas fa-sun"></i>
							</div>
							<div>
								<h1 class="text-center py-5">Login</h1>
							</div>
						</div>
					</div>
					
					<div class="app-content">                    
						<?php if ($this->session->flashdata('error')): ?>
						<div class="alert alert-danger">
							<i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
						</div>
						<?php endif; ?>
						
						<form action="<?= base_url('auth/process_login') ?>" method="post">
							<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
							
							<div class="mb-3">
								<div class="input-group">
									<span class="input-group-text">
										<i class="fas fa-user"></i>
									</span>
									<input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
								</div>
							</div>
							
							<div class="mb-3">
								<div class="input-group">
									<span class="input-group-text">
										<i class="fas fa-lock"></i>
									</span>
									<input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
								</div>
							</div>

							<!-- Perbaikan: Tombol di sebelah kanan -->
							<div class="d-flex justify-content-end mb-3">
								<button type="submit" class="btn-download">
									<i class="fas fa-sign-in-alt"></i> Masuk
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h5>PROGRAM SEDEKAH</h5>
                    <p>Sistem Matahari - Unlimited Titik | Bonus Harian Otomatis</p>
                    <p>&copy; <?= date('Y') ?> Program Sedekah. Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

	<!-- jQuery -->
	<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
	<!-- jQuery UI 1.11.4 -->
	<script src="<?= base_url('assets/plugins/jquery-ui/jquery-ui.min.js') ?>"></script>
	<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
	<script>
		$.widget.bridge('uibutton', $.ui.button)
	</script>
	<!-- Bootstrap 4 -->
	<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
	<!-- SweetAlert2 -->
	<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
	<!-- AdminLTE App -->
	<script src="<?= base_url('assets/dist/js/adminlte.js') ?>"></script>
	<!-- Custom JS -->
	<script src="<?= base_url('assets/dist/js/custom.js') ?>"></script>
    
    <script>
        $(function() {
            // Auto-dismiss alert after 5 seconds
            $('.alert').delay(5000).fadeOut(800);
            
            // Tampilkan notifikasi jika ada
            <?php if ($this->session->flashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: '<?= $this->session->flashdata('success') ?>',
                    timer: 3000,
                    showConfirmButton: false
                });
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?= $this->session->flashdata('error') ?>',
                    timer: 3000,
                    showConfirmButton: false
                });
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('alert')): 
                $alert = $this->session->flashdata('alert');
            ?>
                Swal.fire({
                    icon: '<?= $alert['type'] ?>',
                    title: '<?= $alert['title'] ?>',
                    text: '<?= $alert['message'] ?>',
                    timer: 3000,
                    showConfirmButton: false
                });
            <?php endif; ?>
        });
    </script>
</body>
</html>
