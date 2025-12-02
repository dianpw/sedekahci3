<?php
	defined('BASEPATH') OR exit('No direct script access allowed');
	// Pastikan variabel $active_tab sudah didefinisikan
	if (!isset($active_tab)) {
		// Tentukan active tab berdasarkan URL
		$current_url = current_url();
		$uri = uri_string();
		
		if (strpos($uri, 'dashboard') !== false) {
			$active_tab = 'dashboard';
		} else if (strpos($uri, 'network') !== false) {
			$active_tab = 'network';
		} else if (strpos($uri, 'commission') !== false) {
			$active_tab = 'commission';
		} else if (strpos($uri, 'member/members') !== false || strpos($uri, 'members') !== false) {
			$active_tab = 'members';
		} else if (strpos($uri, 'withdraw') !== false) {
			$active_tab = 'withdraw';
		} else {
			// Default ke dashboard jika tidak cocok dengan yang lain
			$active_tab = 'dashboard';
		}
	}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Program Sedekah - Sistem Matahari Unlimited Titik">
    <title><?= isset($title) ? $title . ' | Program Sedekah' : 'Program Sedekah' ?></title>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= base_url('assets/dist/img/logo.png') ?>">
    
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="  https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') ?>">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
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
		
		.user-dropdown {
			position: relative;
			display: inline-block;
		}
		
		.dropdown-toggle {
			background: none;
			border: none !important;
			color: white;
			cursor: pointer;
			padding: 0.5rem 0;
			transition: all 0.2s ease;
		}

		.dropdown-toggle::after {
			content: none !important;
		}
		
		.dropdown-toggle:hover {
			color: #fff;
		}
		
		.dropdown-menu {
			position: absolute;
			top: 100%;
			right: 0;
			min-width: 200px;
			padding: 0.5rem 0;
			margin: 0.125rem 0 0;
			font-size: 1rem;
			color: #212529;
			text-align: left;
			list-style: none;
			background-color: #fff;
			background-clip: padding-box;
			border: 1px solid rgba(0,0,0,.15);
			border-radius: 0.25rem;
			box-shadow: 0 0.5rem 1rem rgba(0,0,0,.175);
			z-index: 1000;
			display: none;
		}
		
		.user-dropdown:hover .dropdown-menu {
			display: block;
		}
		
		.dropdown-item {
			display: block;
			width: 100%;
			padding: 0.5rem 1.5rem;
			clear: both;
			font-weight: 400;
			color: #212529;
			text-align: inherit;
			white-space: nowrap;
			background-color: transparent;
			border: 0;
			transition: all 0.2s ease;
		}
		
		.dropdown-item:hover {
			background-color: var(--light-color);
			color: var(--primary-color);
		}
		
		.dropdown-item i {
			margin-right: 10px;
			width: 20px;
			text-align: center;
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
                <div class="col-md-6 user-info">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="text-end me-3">
                            <div class="username"><?= $user['full_name'] ?? 'Nama Pengguna' ?></div>
                            <div class="user-id"><?= $user['username'] ?? 'SED-123456' ?></div>
                        </div>
                        <div class="user-dropdown pl-3">
                            <div class="dropdown-toggle">
                                <i class="fas fa-user-circle" style="font-size: 1.8rem; "></i>
                            </div>
                            <div class="dropdown-menu content-nonselectable">
                                <a href="<?= base_url('member/profile') ?>" class="dropdown-item">
                                    <i class="fas fa-user"></i> Profil
                                </a>
                                <a href="<?= base_url('auth/logout') ?>" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Keluar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav nav-justified">
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= $active_tab == 'dashboard' ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('network') ?>" class="nav-link <?= $active_tab == 'network' ? 'active' : '' ?>">
                        <i class="fas fa-sitemap"></i>
                        <span>Jaringan</span>
                    </a>
                </li>
				<li class="nav-item">
					<a href="<?= base_url('points') ?>" class="nav-link <?= $active_tab == 'point' ? 'active' : '' ?>">
						<i class="fas fa-coins"></i>
						<span>Poin</span>
					</a>
				</li>
                <li class="nav-item">
                    <a href="<?= base_url('commission') ?>" class="nav-link <?= $active_tab == 'commission' ? 'active' : '' ?>">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Penghasilan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('member/members') ?>" class="nav-link <?= $active_tab == 'members' ? 'active' : '' ?>">
                        <i class="fas fa-users"></i>
                        <span>Anggota</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('withdraw') ?>" class="nav-link <?= $active_tab == 'withdraw' ? 'active' : '' ?>">
                        <i class="fas fa-wallet"></i>
                        <span>Penarikan</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- Content Area -->
    <div class="content-area">
        <div class="container">
