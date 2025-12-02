<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class AuthController
 * 
 * Controller untuk mengelola proses autentikasi dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola proses login/logout untuk admin dan member
 * - Memproses pendaftaran member baru dengan dua jenis PIN:
 *   * PIN Normal: Memberikan komisi untuk sponsor/upline (Level 1-4)
 *   * PIN Marketing: Tidak memberikan komisi (untuk marketing)
 * - Sistem pendaftaran mengikuti struktur jaringan matahari 4 level
 * - Menggunakan transaksi database untuk memastikan integritas data
 */
class AuthController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Muat semua model yang diperlukan sesuai ERD
        $this->load->model('UserModel');
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
        $this->load->model('NetworkModel');
        $this->load->model('CommissionModel');
        $this->load->model('TransactionModel');
        $this->load->model('ProductModel');
        $this->load->model('LogModel');
        
        $this->load->library('form_validation');
        $this->load->helper('url');
    }
    
    /**
     * Halaman utama autentikasi (login)
     * 
     * Jika pengguna sudah login, akan diarahkan ke dashboard.
     * Jika belum login, akan menampilkan halaman login dengan form username dan password.
     * 
     * Proses autentikasi:
     * 1. Memvalidasi input username dan password
     * 2. Mengecek keberadaan username di database
     * 3. Memverifikasi password yang dimasukkan
     * 4. Membuat session jika login berhasil
     */
    public function index() {
        // Redirect ke dashboard jika sudah login
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        
        $this->load->view('auth/login');
    }
    
    /**
     * Proses login pengguna
     * 
     * 1. Validasi input username dan password
     * 2. Memeriksa keberadaan username di database
     * 3. Memverifikasi password dengan hash yang disimpan
     * 4. Membuat session jika login berhasil
     * 5. Mencatat aktivitas login
     */
    public function process_login() {
        //var_dump($this->input->post('username')); exit;
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Username dan password harus diisi');
            redirect('auth');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            $user = $this->UserModel->login($username, $password);
            
            if (isset($user['error'])) {
                switch ($user['error']) {
                    case 'username':
                        $this->session->set_flashdata('error', 'Username tidak ditemukan');
                        break;
                    case 'password':
                        $this->session->set_flashdata('error', 'Password salah');
                        break;
                    case 'inactive':
                        $this->session->set_flashdata('error', 'Akun Anda tidak aktif');
                        break;
                    default:
                        $this->session->set_flashdata('error', 'Terjadi kesalahan saat login');
                }
                redirect('auth');
            } else {
                // Simpan session dengan data pengguna
                $session_data = [
                    'logged_in' => TRUE,
                    'id_user' => $user['id_user'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'full_name' => $user['full_name'],
                    'dana_account' => $user['dana_account']
                ];
                
                $this->session->set_userdata($session_data);
                
                // Log aktivitas login
                $this->log_activity($user['id_user'], 'login', 'Login berhasil');
                
                // Redirect ke dashboard
                redirect('dashboard');
            }
        }
    }
    
    /**
     * Proses login (untuk backward compatibility)
     * 
     * Method ini digunakan untuk POST request ke /auth/login
     */
    public function login() {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->process_login();
        } else {
            $this->index();
        }
    }
    
    /**
     * Proses logout pengguna
     * 
     * Proses logout:
     * 1. Mencatat aktivitas logout di log sistem
     * 2. Menghancurkan semua data session yang ada
     * 3. Mengarahkan kembali ke halaman login
     * 
     * Keamanan:
     * - Session dihancurkan sepenuhnya untuk mencegah session hijacking
     * - Log aktivitas logout digunakan untuk audit keamanan
     */
    public function logout() {
        // Log aktivitas logout
        if ($this->session->userdata('logged_in')) {
            $this->log_activity($this->session->userdata('id_user'), 'logout', 'Logout berhasil');
        }
        
        // Hancurkan session
        $this->session->sess_destroy();
        
        redirect('auth');
    }
    
    /**
     * Mencatat aktivitas pengguna
     * 
     * Digunakan untuk merekam semua aktivitas penting seperti:
     * - Login dan logout
     * - Pendaftaran member baru
     * - Transfer PIN
     * - Penarikan komisi
     * 
     * Informasi yang dicatat:
     * - ID pengguna yang melakukan aktivitas
     * - Jenis aktivitas yang dilakukan
     * - Deskripsi detail aktivitas
     * - Alamat IP pengguna
     * - User agent (browser/perangkat)
     * 
     * @param string $id_user ID pengguna
     * @param string $action Jenis aktivitas
     * @param string $description Deskripsi aktivitas
     */
    private function log_activity($id_user, $action, $description) {
        $this->LogModel->create_log([
            'id_user' => $id_user,
            'action' => $action,
            'description' => $description,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Proses pendaftaran anggota baru
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Pendaftaran menggunakan PIN Normal atau PIN Marketing
     * - PIN Normal:
     *   * Biaya pendaftaran Rp 100.000
     *   * Admin fee Rp 15.000 ke akun admin
     *   * Memberikan komisi ke sponsor/upline (Level 1-4)
     *   * Level 1-3: Rp 25.000 per level
     *   * Level 4: Rp 10.000 per level
     * - PIN Marketing:
     *   * Tidak ada biaya pendaftaran
     *   * Tidak memberikan komisi ke siapa pun
     *   * Digunakan untuk keperluan marketing
     * 
     * Proses yang dilakukan:
     * 1. Validasi formulir pendaftaran
     * 2. Mengecek jenis PIN yang digunakan
     * 3. Membuat user baru di database
     * 4. Memproses transaksi sesuai jenis PIN
     * 5. Membangun struktur jaringan matahari 4 level
     * 6. Memberikan akses ke produk digital
     * 7. Menggunakan transaksi database untuk menjaga konsistensi
     */
    public function register() {
        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('dana_account', 'Akun Dana', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('terms', 'Syarat dan Ketentuan', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/register');
            return;
        }
        
        // Dapatkan data sponsor yang sedang login
        $sponsor_id = $this->session->userdata('id_user');
        
        // Periksa jenis PIN yang digunakan untuk pendaftaran
        $pin_type = $this->session->userdata('pin_type');
        $pin_id = $this->session->userdata('pin_id');
        
        if (!$pin_type || !$pin_id) {
            $this->session->set_flashdata('error', 'Session PIN tidak valid. Silakan pilih PIN terlebih dahulu.');
            redirect('points/redeem');
            return;
        }
        
        // Persiapkan data untuk pendaftaran
        $data = [
            'full_name' => $this->input->post('full_name'),
            'username' => $this->input->post('username'),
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
        
        // Mulai transaksi database untuk memastikan konsistensi data
        $this->db->trans_start();
        
        try {
            // Simpan user baru ke database
            $new_id_user = $this->UserModel->register_user($data);
            
            if (!$new_id_user) {
                throw new Exception('Gagal membuat akun user baru');
            }
            
            // Proses berbeda berdasarkan jenis PIN
            if ($pin_type == 'normal') {
                // PIN Normal: Hitung komisi dan admin fee
                
                // Buat transaksi pendaftaran (Rp 100.000)
                $transaction_id = 'trx_' . bin2hex(random_bytes(16));
                $this->TransactionModel->create_transaction([
                    'id_transaction' => $transaction_id,
                    'id_user' => $new_id_user,
                    'amount' => 100000,
                    'transaction_type' => 'registration',
                    'status' => 'success',
                    'description' => 'Pembayaran pendaftaran dengan PIN Normal'
                ]);
                
                // Catat admin fee (Rp 15.000) ke akun admin
                $admin_id = $this->config->item('admin_id');
                $this->TransactionModel->create_transaction([
                    'id_transaction' => 'trx_' . bin2hex(random_bytes(16)),
                    'id_user' => $admin_id,
                    'amount' => 15000,
                    'transaction_type' => 'admin_fee',
                    'status' => 'success',
                    'description' => 'Admin fee untuk pendaftaran dengan PIN Normal'
                ]);
                
                // Bangun struktur jaringan matahari 4 level
                $network_path = $this->NetworkModel->process_network($sponsor_id, $new_id_user);
                
                // Hitung komisi untuk sponsor dan upline (Level 1-4)
                if ($network_path) {
                    $this->CommissionModel->process_registration_commission($transaction_id, $new_id_user, $network_path);
                }
                
                // Kurangi saldo PIN Normal sponsor
                $this->NormalPinModel->use_pin($pin_id);
                
            } else {
                // PIN Marketing: Tidak ada komisi dan admin fee
                
                // Bangun struktur jaringan tanpa komisi
                $this->NetworkModel->process_network_with_empty_points($sponsor_id, $new_id_user);
                
                // Catat penggunaan PIN Marketing
                $this->MarketingPinModel->use_pin($pin_id);
                
                // Buat transaksi untuk catatan pendaftaran marketing
                $this->TransactionModel->create_transaction([
                    'id_transaction' => 'trx_' . bin2hex(random_bytes(16)),
                    'id_user' => $new_id_user,
                    'amount' => 0,
                    'transaction_type' => 'marketing_registration',
                    'status' => 'success',
                    'description' => 'Pendaftaran dengan PIN Marketing'
                ]);
            }
            
            // Berikan akses ke semua produk digital
            $products = $this->ProductModel->get_all_products();
            $product_ids = array_column($products, 'id_product');
            $this->ProductModel->grant_product_access($new_id_user, $product_ids);
            
            // Reset session PIN setelah digunakan
            $this->session->unset_userdata('pin_type');
            $this->session->unset_userdata('pin_id');
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaksi database gagal');
            }
            
            $this->session->set_flashdata('success', 'Pendaftaran berhasil! Member baru telah ditambahkan ke jaringan Anda.');
            redirect('member/members');
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error pendaftaran: ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
            $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            redirect('auth/register');
        }
    }
}
