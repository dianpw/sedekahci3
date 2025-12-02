<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| File ini mengatur pemetaan URI ke fungsi controller yang sesuai.
|
| Sesuai dengan ERD dan DFD terbaru Program Sedekah:
| - Konsep "poin" berubah menjadi "PIN Normal" dan "PIN Marketing"
| - Sistem matahari unlimited titik dengan struktur 4 level
| - Komisi harian untuk level 1-4 melalui akun Dana
| - Transaksi admin fee Rp 15.000 per pendaftaran PIN Normal
*/

/*
|--------------------------------------------------------------------------
| Route Default
|--------------------------------------------------------------------------
| Route yang diakses saat tidak ada URI yang ditentukan
*/
$route['default_controller'] = 'AuthController';
$route['404_override'] = '';
$route['translate_uri_dashes'] = False;

/*
|--------------------------------------------------------------------------
| Route Autentikasi
|--------------------------------------------------------------------------
| Route untuk proses login, logout, dan pendaftaran anggota baru
*/
$route['/'] = 'AuthController/index';  // Halaman utama/login
$route['auth'] = 'AuthController/index';
$route['auth/login'] = 'AuthController/login';   // GET request untuk menampilkan form
$route['auth/process_login'] = 'AuthController/process_login';  // POST request untuk proses login
$route['auth/logout'] = 'AuthController/logout';  // Proses logout
$route['auth/register'] = 'AuthController/register';  // Pendaftaran member

/*
|--------------------------------------------------------------------------
| Route Dashboard
|--------------------------------------------------------------------------
| Route untuk halaman dashboard utama
*/
$route['dashboard'] = 'DashboardController/index';

/*
|--------------------------------------------------------------------------
| Route Anggota
|--------------------------------------------------------------------------
| Route terkait manajemen anggota dan profil
*/
$route['member'] = 'MemberController/index';
$route['member/register'] = 'MemberController/register';  // Halaman registrasi
$route['member/process-registration'] = 'MemberController/process_registration';  // Proses registrasi
$route['member/members'] = 'MemberController/members';  // Daftar jaringan
$route['member/profile'] = 'MemberController/profile';  // Profil anggota
$route['member/update_profile'] = 'MemberController/update_profile';  // Update profil
$route['member/direct-members'] = 'MemberController/direct_members';  // Member langsung

/*
|--------------------------------------------------------------------------
| Route Jaringan
|--------------------------------------------------------------------------
| Route untuk visualisasi struktur jaringan 4 level sistem matahari
*/
$route['network'] = 'NetworkController/index';
$route['network/data'] = 'NetworkController/get_network_data';  // Data JSON untuk visualisasi

/*
|--------------------------------------------------------------------------
| Route Komisi
|--------------------------------------------------------------------------
| Route terkait komisi harian dan penarikan melalui akun Dana
*/
$route['commission'] = 'CommissionController/index';  // Dashboard komisi
$route['commission/withdrawals'] = 'CommissionController/withdraws';  // Form penarikan
$route['commission/process_withdrawal'] = 'CommissionController/withdraw';  // Proses penarikan
$route['commission/withdrawal_history'] = 'CommissionController/history';  // Riwayat penarikan
$route['commission/daily_bonus'] = 'CommissionController/daily_bonus';  // Bonus harian

/*
|--------------------------------------------------------------------------
| Route PIN (sebelumnya Poin)
|--------------------------------------------------------------------------
| Route untuk manajemen PIN Normal dan PIN Marketing
*/
$route['pins'] = 'PointController/index';  // Dashboard PIN
$route['pins/normal'] = 'PointController/trans_normal';  // Form transfer PIN Normal
$route['pins/transfer-normal'] = 'PointController/transfer_normal';  // Proses transfer PIN Normal
$route['pins/redeem-normal'] = 'PointController/redeem_normal_form';  // Form penukaran PIN Normal
$route['pins/process-redeem-normal'] = 'PointController/redeem_normal';  // Proses penukaran PIN Normal
$route['pins/marketing'] = 'PointController/redeem_marketing_form';  // Form penukaran PIN Marketing
$route['pins/process-redeem-marketing'] = 'PointController/redeem_marketing';  // Proses penukaran PIN Marketing
$route['pins/history'] = 'PointController/history';  // Riwayat transaksi PIN

/*
|--------------------------------------------------------------------------
| Route Admin
|--------------------------------------------------------------------------
| Route khusus untuk administrator sistem
*/
$route['admin/dashboard'] = 'AdminController/index';  // Dashboard admin
$route['admin/members'] = 'AdminController/members';  // Daftar anggota
$route['admin/create-member'] = 'AdminController/create_member';  // Form buat anggota
$route['admin/process_create_member'] = 'AdminController/process_create_member';  // Proses buat anggota
$route['admin/transactions'] = 'AdminController/transactions';  // Riwayat transaksi
$route['admin/reports'] = 'AdminController/reports';  // Laporan utama
$route['admin/generate_monthly_report'] = 'AdminController/generate_monthly_report';  // Generate laporan bulanan
$route['admin/normal-pins'] = 'AdminController/normal_pins';  // Manajemen PIN Normal
$route['admin/marketing-pins'] = 'AdminController/marketing_pins';  // Manajemen PIN Marketing
$route['admin/create-marketing-pin'] = 'AdminController/create_marketing_pin';  // Buat PIN Marketing

/*
|--------------------------------------------------------------------------
| Route Cron
|--------------------------------------------------------------------------
| Route untuk proses otomatis yang dijalankan secara berkala
*/
$route['cron/process_daily_commissions'] = 'CronController/process_daily_commissions';  // Proses komisi harian
$route['cron/check_marketing_pins_expiry'] = 'CronController/check_marketing_pins_expiry';  // Cek PIN Marketing kadaluarsa
$route['cron/reclaim_unused_pins'] = 'CronController/reclaim_unused_pins';  // Reclaim PIN tidak terpakai
$route['cron/generate_daily_report'] = 'CronController/generate_daily_report';  // Generate laporan harian


// Seeder routes
$route['seed'] = 'SeedController/index';
$route['seed/run/(:any)'] = 'SeedController/run/$1';
$route['seed/main'] = 'SeedController/main';
