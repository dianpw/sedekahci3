<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class AdminController
 * 
 * Controller untuk mengelola fitur administrasi dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola PIN Normal dan PIN Marketing
 * - Memantau struktur jaringan 4 level (Level 1-4)
 * - Menghitung komisi harian sesuai struktur sistem matahari
 * - Memproses pembayaran komisi otomatis melalui akun Dana
 * 
 * Fitur utama yang tersedia untuk admin:
 * - Manajemen PIN (pembuatan, distribusi, monitoring)
 * - Pembuatan member baru secara manual
 * - Monitoring transaksi pendaftaran dan penarikan
 * - Analisis statistik jaringan dan komisi
 * - Pembuatan laporan harian/bulanan
 * 
 * Struktur komisi harian dalam Program Sedekah (sistem matahari):
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * -------------------------------------------
 * Total Komisi Harian: Rp 455.000
 * 
 * Sumber pendapatan admin:
 * - Admin fee Rp 15.000 per pendaftaran (PIN Normal)
 * - Penjualan PIN Normal ke member eksisting
 */
class AdminController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Cek apakah user sudah login sebelum mengakses halaman admin
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Hanya admin yang bisa mengakses halaman ini
        if ($this->session->userdata('role') != 'admin') {
            redirect('dashboard');
        }
        
        // Muat semua model yang diperlukan untuk fitur admin
        $this->load->model('UserModel');
        $this->load->model('ReportModel');
        $this->load->model('TransactionModel');
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
        $this->load->model('NetworkModel');
        $this->load->model('CommissionModel');
        $this->load->library('pagination');
    }
    
    /**
     * Menampilkan daftar semua anggota dalam sistem
     * 
     * Halaman ini menampilkan:
     * - Daftar semua anggota dengan pagination
     * - Informasi dasar anggota (username, nama, dll)
     * - Jenis PIN yang digunakan untuk pendaftaran (normal/marketing)
     * - Status keanggotaan (aktif/tidak aktif)
     * - Tanggal bergabung
     * 
     * Data yang diproses:
     * - Total jumlah anggota untuk pagination
     * - Data anggota dengan batas per halaman (10 data)
     * - Informasi halaman saat ini untuk navigasi
     */
    public function members() {
        // Konfigurasi pagination untuk daftar anggota
        $config['base_url'] = base_url('admin/members');
        $config['total_rows'] = $this->UserModel->count_members();
        $config['per_page'] = 10; // Jumlah data per halaman
        $config['uri_segment'] = 3; // Segment URL untuk halaman
        
        // Konfigurasi tampilan pagination
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        
        $this->pagination->initialize($config);
        
        // Dapatkan data anggota dengan pagination
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['members'] = $this->UserModel->get_all_members($config['per_page'], $page);
        $data['total_rows'] = $config['total_rows']; // Kirim total anggota ke view
        $data['pagination'] = $this->pagination->create_links();
        
        // Load view halaman daftar anggota
        $this->load->view('admin/members', $data);
    }
    
    /**
     * Menampilkan halaman pembuatan anggota baru
     * 
     * Halaman ini menampilkan:
     * - Form untuk membuat anggota baru
     * - Pilihan jenis PIN (Normal/Marketing)
     * - Daftar sponsor yang tersedia (admin dan member aktif)
     * 
     * Perbedaan jenis PIN:
     * - PIN Normal: Memberikan komisi ke sponsor/upline (Level 1-4)
     * - PIN Marketing: Tidak memberikan komisi, hanya untuk pertumbuhan jaringan
     */
    public function create_member() {
        // Dapatkan semua user yang bisa menjadi sponsor (hanya admin dan member aktif)
        $data['sponsors'] = $this->UserModel->get_all_sponsors();
        
        // Load view halaman pembuatan anggota baru
        $this->load->view('admin/create_member', $data);
    }
    
    /**
     * Memproses pembuatan anggota baru oleh admin
     * 
     * Proses pembuatan anggota baru meliputi:
     * 1. Validasi data formulir
     * 2. Memilih jenis PIN (Normal/Marketing)
     * 3. Membuat user baru dengan format ID SED-XXXXXX
     * 4. Menentukan sponsor dan membangun struktur jaringan
     * 
     * Perbedaan berdasarkan jenis PIN:
     * - PIN Normal:
     *   * Biaya pendaftaran Rp 100.000
     *   * Admin fee Rp 15.000
     *   * Membangun struktur jaringan 4 level
     *   * Menghitung komisi untuk sponsor/upline
     * - PIN Marketing:
     *   * Tidak ada biaya pendaftaran
     *   * Tidak ada admin fee
     *   * Membuat jaringan tanpa komisi
     *   * Hanya mencatat sponsor tanpa upline
     */
    public function process_create_member() {
        $this->load->library('form_validation');
        
        // Validasi formulir pembuatan anggota baru
        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('dana_account', 'Akun Dana', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('pin_type', 'Jenis PIN', 'required|in_list[normal,marketing]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/create-member');
        } else {
            $pin_type = $this->input->post('pin_type');
            $sponsor_id = $this->input->post('sponsor_id') ?: null;
            
            // Persiapkan data anggota baru
            $data = [
                'full_name' => $this->input->post('full_name'),
                'username' => 'SED-' . substr(md5(uniqid(rand(), true)), 0, 6),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'dana_account' => $this->input->post('dana_account'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $sponsor_id,
                'pin_type' => $pin_type,
                'created_at' => date('Y-m-d H:i:s'),
                'is_active' => 1
            ];
            
            // Mulai transaksi database
            $this->db->trans_start();
            
            try {
                // Buat user baru
                $new_user_id = $this->UserModel->create_user($data);
                
                if (!$new_user_id) {
                    throw new Exception('Gagal membuat user baru');
                }
                
                // Proses berbeda berdasarkan jenis PIN
                if ($pin_type == 'normal') {
                    // Buat transaksi pendaftaran untuk PIN Normal
                    $transaction_id = 'trx_' . bin2hex(random_bytes(16));
                    $this->TransactionModel->create_transaction([
                        'id_transaction' => $transaction_id,
                        'id_user' => $new_user_id,
                        'amount' => 100000,
                        'transaction_type' => 'registration',
                        'status' => 'success',
                        'description' => 'Pembayaran pendaftaran dengan PIN Normal'
                    ]);
                    
                    // Catat admin fee Rp 15.000
                    $this->TransactionModel->create_transaction([
                        'id_transaction' => 'trx_' . bin2hex(random_bytes(16)),
                        'id_user' => $this->session->userdata('id_user'),
                        'amount' => 15000,
                        'transaction_type' => 'admin_fee',
                        'status' => 'success',
                        'description' => 'Admin fee untuk pendaftaran dengan PIN Normal'
                    ]);
                    
                    // Bangun struktur jaringan matahari 4 level jika ada sponsor
                    if ($sponsor_id) {
                        $network_path = $this->NetworkModel->process_network($sponsor_id, $new_user_id);
                        
                        // Proses komisi untuk sponsor/upline (Level 1-4)
                        if ($network_path) {
                            $this->CommissionModel->process_registration_commission($transaction_id, $new_user_id, $network_path);
                        }
                    }
                } else {
                    // PIN Marketing: Tidak ada transaksi pembayaran dan komisi
                    // Hanya mencatat sponsor tanpa membangun struktur jaringan lengkap
                    if ($sponsor_id) {
                        $this->NetworkModel->process_network_with_empty_points($sponsor_id, $new_user_id);
                    }
                }
                
                // Berikan akses ke produk digital
                $this->load->model('ProductModel');
                $products = $this->ProductModel->get_all_products();
                $product_ids = array_column($products, 'id_product');
                $this->ProductModel->grant_product_access($new_user_id, $product_ids);
                
                // Log aktivitas pembuatan anggota baru
                $this->log_activity(
                    $this->session->userdata('id_user'), 
                    'create_member', 
                    'Membuat member baru dengan PIN ' . ($pin_type == 'normal' ? 'Normal' : 'Marketing') . ': ' . $this->input->post('full_name')
                );
                
                $this->db->trans_complete();
                
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception('Transaksi database gagal');
                }
                
                $this->session->set_flashdata('success', 'Member baru berhasil dibuat');
                redirect('admin/members');
                
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', 'Error pembuatan member: ' . $e->getMessage());
                $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                redirect('admin/create-member');
            }
        }
    }
    
    /**
     * Menampilkan halaman manajemen PIN Normal
     * 
     * Halaman ini menampilkan:
     * - Daftar PIN Normal yang tersedia
     * - Daftar PIN Normal yang sudah digunakan
     * - Form untuk menambah PIN Normal baru
     * - Form untuk mentransfer PIN Normal ke member
     */
    public function normal_pins() {
        // Konfigurasi pagination
        $config['base_url'] = base_url('admin/normal-pins');
        $config['total_rows'] = $this->NormalPinModel->count_pins();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        
        // Konfigurasi tampilan pagination
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        
        $this->pagination->initialize($config);
        
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['pins'] = $this->NormalPinModel->get_all_pins($config['per_page'], $page);
        $data['total_rows'] = $config['total_rows'];
        $data['pagination'] = $this->pagination->create_links();
        
        // Dapatkan daftar member untuk transfer PIN
        $data['members'] = $this->UserModel->get_all_active_members();
        
        $this->load->view('admin/normal_pins', $data);
    }
    
    /**
     * Menampilkan halaman manajemen PIN Marketing
     * 
     * Halaman ini menampilkan:
     * - Daftar PIN Marketing yang tersedia
     * - Daftar PIN Marketing yang sudah digunakan
     * - Form untuk membuat PIN Marketing baru
     * - Form untuk memberikan PIN Marketing ke member
     * 
     * Karakteristik PIN Marketing:
     * - Memiliki masa kadaluarsa (default 7 hari)
     * - Hanya bisa digunakan sekali
     * - Dibuat dan didistribusikan oleh admin
     * - Tidak menghasilkan komisi untuk siapa pun
     */
    public function marketing_pins() {
        // Konfigurasi pagination
        $config['base_url'] = base_url('admin/marketing-pins');
        $config['total_rows'] = $this->MarketingPinModel->count_pins();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        
        // Konfigurasi tampilan pagination
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        
        $this->pagination->initialize($config);
        
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['pins'] = $this->MarketingPinModel->get_all_pins($config['per_page'], $page);
        $data['total_rows'] = $config['total_rows'];
        $data['pagination'] = $this->pagination->create_links();
        
        // Dapatkan daftar member untuk pemberian PIN
        $data['members'] = $this->UserModel->get_all_active_members();
        
        $this->load->view('admin/marketing_pins', $data);
    }
    
    /**
     * Memproses pembuatan PIN Marketing baru
     * 
     * Proses pembuatan PIN Marketing meliputi:
     * 1. Validasi jumlah PIN yang akan dibuat
     * 2. Validasi masa berlaku (expiry days)
     * 3. Membuat PIN Marketing dengan prefix khusus
     * 4. Menyimpan PIN ke database dengan status aktif
     * 5. Mengatur tanggal kadaluarsa berdasarkan input admin
     * 
     * Karakteristik PIN Marketing:
     * - Format PIN: MKT-XXXXXX (unik)
     * - Masa berlaku terbatas sesuai input admin
     * - Hanya bisa digunakan sekali
     * - Dapat diberikan ke member tertentu atau tersedia umum
     */
    public function create_marketing_pin() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('quantity', 'Jumlah PIN', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('expiry_days', 'Masa Berlaku (hari)', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('target_member', 'Target Member', 'alpha_dash');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/marketing-pins');
        } else {
            $quantity = $this->input->post('quantity');
            $expiry_days = $this->input->post('expiry_days');
            $target_member_id = $this->input->post('target_member') ?: null;
            $admin_id = $this->session->userdata('id_user');
            
            // Hitung tanggal kadaluarsa
            $expiry_date = date('Y-m-d H:i:s', strtotime("+$expiry_days days"));
            
            $this->db->trans_start();
            
            try {
                for ($i = 0; $i < $quantity; $i++) {
                    $pin_code = 'MKT-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
                    
                    $pin_data = [
                        'id_pin' => 'pin_' . bin2hex(random_bytes(8)),
                        'pin_code' => $pin_code,
                        'issued_by' => $admin_id,
                        'owner_id' => $target_member_id,
                        'status' => 'active',
                        'is_used' => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                        'expiry_date' => $expiry_date
                    ];
                    
                    $this->MarketingPinModel->create_pin($pin_data);
                }
                
                $this->db->trans_complete();
                
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception('Gagal membuat PIN Marketing');
                }
                
                $this->session->set_flashdata('success', 'Berhasil membuat ' . $quantity . ' PIN Marketing');
                $this->log_activity($admin_id, 'create_marketing_pin', 'Membuat ' . $quantity . ' PIN Marketing dengan masa berlaku ' . $expiry_days . ' hari');
                
                redirect('admin/marketing-pins');
                
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', 'Error pembuatan PIN Marketing: ' . $e->getMessage());
                $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                redirect('admin/marketing-pins');
            }
        }
    }
    
    /**
     * Menampilkan daftar semua transaksi dalam sistem
     * 
     * Halaman ini menampilkan:
     * - Daftar transaksi pendaftaran dan penarikan
     * - Transaksi admin fee
     * - Transaksi komisi harian
     * - Informasi pengguna yang terkait
     * - Jenis transaksi dan status
     * - Waktu transaksi
     * 
     * Data yang diproses:
     * - Total transaksi untuk pagination
     * - Data transaksi dengan batas per halaman (10 data)
     * - Informasi halaman saat ini untuk navigasi
     */
    public function transactions() {
        // Hitung total transaksi
        $total_rows = $this->TransactionModel->count_all_transactions();
        
        // Konfigurasi pagination untuk daftar transaksi
        $config['base_url'] = base_url('admin/transactions');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        
        // Konfigurasi tampilan pagination
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        
        $this->pagination->initialize($config);
        
        // Dapatkan data transaksi dengan pagination
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['transactions'] = $this->TransactionModel->get_all_transactions($config['per_page'], $page);
        $data['total_rows'] = $total_rows;
        $data['pagination'] = $this->pagination->create_links();
        
        // Load view halaman daftar transaksi
        $this->load->view('admin/transactions', $data);
    }
    
    /**
     * Menampilkan halaman laporan admin
     * 
     * Halaman ini menampilkan:
     * - Laporan statistik harian (pertumbuhan jaringan, transaksi)
     * - Laporan bulanan (omset, komisi, member baru)
     * - Laporan struktur jaringan (member per level)
     * - Laporan PIN (normal dan marketing)
     * - Data transaksi bulanan untuk analisis lebih lanjut
     * 
     * Data yang diproses:
     * - Laporan harian untuk monitoring harian
     * - Laporan bulanan untuk bulan saat ini
     * - Laporan struktur jaringan untuk analisis kesehatan sistem
     * - Laporan penggunaan PIN untuk manajemen stok
     */
    public function reports() {
        $this->load->model('ReportModel');
        
        // Dapatkan tahun dan bulan saat ini
        $year = date('Y');
        $month = date('m');
        
        // Ambil data laporan harian
        $data['daily_report'] = $this->ReportModel->get_daily_report();
        
        // Ambil data laporan bulanan
        $data['monthly_report'] = $this->ReportModel->get_monthly_report($year, $month);
        
        // Ambil data laporan jaringan
        $data['network_report'] = $this->ReportModel->get_network_report();
        
        // Ambil data laporan PIN
        $data['pin_report'] = $this->ReportModel->get_pin_report();
        
        // Ambil data transaksi bulanan
        $data['transaction_report'] = $this->TransactionModel->get_monthly_transaction_report($year, $month);
        
        // Load view halaman laporan admin
        $this->load->view('admin/reports', $data);
    }
    
    /**
     * Menghasilkan laporan bulanan dalam format PDF
     * 
     * Fungsi ini:
     * - Menerima input tahun dan bulan dari formulir
     * - Mengambil data laporan untuk periode yang ditentukan
     * - Menghasilkan file PDF menggunakan library dompdf
     * - Mengirimkan file PDF ke browser untuk diunduh
     * 
     * Isi laporan bulanan:
     * - Ringkasan statistik member baru
     * - Omset pendaftaran
     * - Total komisi yang dibayarkan
     * - Total admin fee
     * - Pertumbuhan jaringan per level
     * - Penggunaan PIN (normal dan marketing)
     */
    public function generate_monthly_report() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('year', 'Tahun', 'required|numeric');
        $this->form_validation->set_rules('month', 'Bulan', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/reports');
        } else {
            $year = $this->input->post('year');
            $month = $this->input->post('month');
            
            $this->load->model('ReportModel');
            $data['monthly_report'] = $this->ReportModel->get_monthly_report($year, $month);
            $data['year'] = $year;
            $data['month'] = $month;
            
            // Generate PDF menggunakan library dompdf
            $this->load->library('pdf');
            $this->pdf->load_view('admin/report_pdf', $data);
            $this->pdf->render();
            $this->pdf->stream("laporan_bulanan_{$year}_{$month}.pdf");
        }
    }
    
    /**
     * Memproses pembayaran komisi harian otomatis
     * 
     * Proses pembayaran komisi harian meliputi:
     * 1. Mencari anggota dengan saldo komisi >= Rp 50.000
     * 2. Memvalidasi akun Dana anggota
     * 3. Membuat transaksi penarikan untuk setiap anggota
     * 4. Mengirim komisi ke akun Dana menggunakan API
     * 5. Memperbarui status komisi menjadi 'paid'
     * 
     * Karakteristik pembayaran komisi:
     * - Dilakukan otomatis setiap hari
     * - Minimal penarikan Rp 50.000
     * - Hanya komisi dari PIN Normal yang dihitung
     * - Dikirim ke akun Dana yang terdaftar
     */
    public function process_daily_commissions() {
        // Cek apakah request berasal dari CLI atau memiliki token valid
        if (!$this->input->is_cli_request() && $this->input->get('token') !== CRON_TOKEN) {
            show_error('Akses ditolak', 403);
        }
        
        try {
            $processed = $this->CommissionModel->process_daily_commissions();
            
            // Log aktivitas pembayaran komisi
            $this->log_activity(
                $this->session->userdata('id_user') ?: 'system', 
                'daily_commission', 
                'Memproses pembayaran komisi harian untuk ' . $processed . ' anggota'
            );
            
            if ($this->input->is_cli_request()) {
                echo "Berhasil memproses {$processed} pembayaran komisi harian\n";
            } else {
                $this->session->set_flashdata('success', "Berhasil memproses {$processed} pembayaran komisi harian");
                redirect('admin/reports');
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error pembayaran komisi harian: ' . $e->getMessage());
            
            if ($this->input->is_cli_request()) {
                echo "Error: " . $e->getMessage() . "\n";
                exit(1);
            } else {
                $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                redirect('admin/reports');
            }
        }
    }
    
    /**
     * Mencatat aktivitas admin dalam sistem
     * 
     * Digunakan untuk merekam semua aktivitas penting seperti:
     * - Pembuatan anggota baru
     * - Pembuatan PIN Marketing
     * - Pembayaran komisi harian
     * - Perubahan data sistem
     * - Akses ke fitur kritis
     * 
     * Informasi yang dicatat:
     * - ID admin yang melakukan aktivitas
     * - Jenis aktivitas
     * - Deskripsi detail aktivitas
     * - Alamat IP admin
     * - User agent (browser/perangkat)
     * - Waktu aktivitas
     * 
     * @param string $id_user ID admin
     * @param string $action Jenis aktivitas
     * @param string $description Deskripsi aktivitas
     */
    private function log_activity($id_user, $action, $description) {
        $this->load->model('LogModel');
        $this->LogModel->create_log([
            'id_log' => 'log_' . bin2hex(random_bytes(8)),
            'id_user' => $id_user,
            'action' => $action,
            'description' => $description,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
