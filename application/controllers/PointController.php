<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class PointController
 * 
 * Controller untuk mengelola sistem PIN dalam Program Sedekah.
 * 
 * Catatan: Konsep "poin" telah diubah menjadi "PIN" sesuai ERD dan DFD terbaru. 
 * Ada dua jenis PIN dalam sistem:
 * 1. PIN Normal: Menghasilkan komisi harian untuk upline (Level 1-4)
 * 2. PIN Marketing: Tidak menghasilkan komisi, digunakan untuk marketing
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Struktur komisi mengikuti pola 4 level dengan perhitungan:
 *   * Level 1-3: Rp 25.000 per member
 *   * Level 4: Rp 10.000 per member
 * - Setiap PIN Normal yang digunakan menghasilkan komisi untuk sponsor dan upline
 * - Setiap PIN Marketing yang digunakan hanya untuk pertumbuhan jaringan tanpa komisi
 * - Total potensial penghasilan harian: Rp 455.000 per member
 * - Admin fee Rp 15.000 per pendaftaran dengan PIN Normal
 */
class PointController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Cek apakah user sudah login sebelum mengakses halaman sistem PIN
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Muat semua model yang diperlukan sesuai ERD terbaru
        $this->load->model('UserModel');
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
        $this->load->model('NetworkModel');
        $this->load->model('CommissionModel');
        $this->load->model('TransactionModel');
        $this->load->model('LogModel');
        $this->load->library('form_validation');
        $this->load->library('pagination');
    }
    
    /**
     * Menampilkan halaman utama sistem PIN
     * 
     * Halaman ini menampilkan:
     * - Status PIN Normal yang dimiliki user
     * - Status PIN Marketing yang dimiliki user
     * - Riwayat transaksi PIN (pembelian, transfer, penggunaan)
     * - Informasi tentang perbedaan PIN Normal dan PIN Marketing
     * 
     * Data yang diproses:
     * - Data user lengkap dari UserModel
     * - Jumlah PIN Normal yang tersedia
     * - Jumlah PIN Marketing yang tersedia
     * - Riwayat transaksi PIN untuk referensi
     */
    public function index() {
        $id_user = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($id_user);
        
        // Dapatkan status PIN Normal
        $data['normal_pins'] = $this->NormalPinModel->count_user_pins($id_user);
        
        // Dapatkan status PIN Marketing
        $data['marketing_pins'] = $this->MarketingPinModel->count_user_pins($id_user);
        
        // Dapatkan riwayat transaksi PIN (gabungan normal dan marketing)
        $data['pin_transactions'] = $this->get_pin_transactions($id_user);
        
        // Load view halaman utama sistem PIN
        $this->load->view('member/pins/index', $data);
    }
    
    /**
     * Mendapatkan riwayat transaksi PIN (gabungan normal dan marketing)
     * 
     * Digunakan untuk menampilkan seluruh riwayat transaksi terkait PIN:
     * - Pembelian PIN Normal
     * - Penerimaan PIN Marketing dari admin
     * - Penggunaan PIN untuk pendaftaran
     * - Transfer PIN ke member lain
     * 
     * Data yang digabungkan:
     * - Transaksi PIN Normal dari NormalPinModel
     * - Transaksi PIN Marketing dari MarketingPinModel
     * - Diurutkan berdasarkan tanggal transaksi terbaru
     * 
     * @param string $user_id ID user yang akan ditampilkan riwayatnya
     * @return array Riwayat transaksi PIN
     */
    private function get_pin_transactions($user_id) {
        // Ambil transaksi PIN Normal
        $normal_transactions = $this->NormalPinModel->get_user_transactions($user_id);
        
        // Ambil transaksi PIN Marketing
        $marketing_transactions = $this->MarketingPinModel->get_user_transactions($user_id);
        
        // Gabungkan dan urutkan berdasarkan tanggal
        $all_transactions = array_merge($normal_transactions, $marketing_transactions);
        
        usort($all_transactions, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return $all_transactions;
    }
    
    /**
     * Memproses transfer PIN Normal ke anggota lain
     * 
     * Proses transfer PIN Normal meliputi:
     * 1. Validasi jumlah PIN yang akan ditransfer
     * 2. Verifikasi password pengguna
     * 3. Memastikan username tujuan valid
     * 4. Memastikan memiliki PIN yang cukup
     * 5. Melakukan transfer PIN menggunakan NormalPinModel
     * 
     * Perbedaan berdasarkan peran pengguna:
     * - Admin: Bisa mentransfer PIN tanpa mengurangi saldo sendiri
     * - Member: Hanya bisa mentransfer PIN yang dimiliki
     * 
     * Karakteristik PIN Normal:
     * - Dapat ditransfer antar member
     * - Digunakan untuk pendaftaran member baru
     * - Menghasilkan komisi untuk sponsor/upline (Level 1-4)
     */
    public function transfer_normal() {
        $id_user = $this->session->userdata('id_user');
        $role = $this->session->userdata('role');

        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($id_user);
        
        // Dapatkan status PIN Normal
        $data['normal_pins'] = $this->NormalPinModel->count_user_pins($id_user);
        
        // Validasi form transfer PIN
        $this->form_validation->set_rules('target_username', 'Username Tujuan', 'required');
        $this->form_validation->set_rules('pins', 'Jumlah PIN', 'required|numeric|greater_than[0]|integer');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());			
            redirect('pins/trans-normal');
        } else {
            $target_username = $this->input->post('target_username');
            $pins = $this->input->post('pins');
            $password = $this->input->post('password');
            
            // Verifikasi password pengguna
            $user = $this->UserModel->get_user_by_id($id_user);
            if (!password_verify($password, $user['password'])) {
                $this->session->set_flashdata('error', 'Password salah');
                redirect('pins/transfer-normal');
                return;
            }
            
            // Cek apakah username tujuan ada dalam sistem
            $target_user = $this->UserModel->get_user_by_username($target_username);
            if (!$target_user) {
                $this->session->set_flashdata('error', 'Username tujuan tidak ditemukan');
                redirect('pins/transfer-normal');
                return;
            }
            
            // Untuk member, cek apakah memiliki PIN yang cukup
            if ($role != 'admin') {
                $normal_pins = $this->NormalPinModel->count_user_pins($id_user);
                if ($pins > $normal_pins) {
                    $this->session->set_flashdata('error', 'PIN tidak mencukupi');
                    $this->load->view('member/pins/transfer_normal', $data);
                    return;
                }
            }
            
            // Lakukan transfer PIN
            $result = $this->NormalPinModel->transfer_pins($id_user, $target_user['id_user'], $pins);

            if ($result) {
                $this->session->set_flashdata('success', "Transfer $pins PIN Normal berhasil");
            } else {
                $this->session->set_flashdata('error', 'Transfer PIN gagal');
            }
            
            redirect('pins');
        }
    }

    /**
     * Menampilkan halaman form transfer PIN Normal
     * 
     * Halaman ini menampilkan:
     * - Form untuk mentransfer PIN Normal ke anggota lain
     * - Informasi saldo PIN Normal saat ini
     * - Validasi form sebelum transfer
     * 
     * Data yang diproses:
     * - Data user lengkap
     * - Jumlah PIN Normal yang tersedia
     */
    public function trans_normal(){
        $id_user = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($id_user);
        
        // Dapatkan jumlah PIN Normal yang tersedia
        $data['normal_pins'] = $this->NormalPinModel->count_user_pins($id_user);
        
        // Load view halaman form transfer PIN Normal
        $this->load->view('member/pins/transfer_normal', $data);
    }
    
    /**
     * Memproses penukaran PIN Normal untuk pendaftaran anggota baru
     * 
     * Proses penukaran PIN Normal meliputi:
     * 1. Verifikasi password pengguna
     * 2. Memastikan memiliki PIN Normal yang cukup
     * 3. Menyimpan informasi PIN untuk proses registrasi
     * 4. Mengurangi saldo PIN Normal
     * 5. Mengarahkan ke halaman registrasi
     * 
     * Karakteristik PIN Normal:
     * - Setiap pendaftaran membutuhkan 1 PIN Normal
     * - PIN Normal menghasilkan komisi untuk sponsor/upline
     * - Komisi dihitung sesuai struktur jaringan matahari (Level 1-4)
     * - Admin fee Rp 15.000 per pendaftaran
     * 
     * Setelah penukaran berhasil, pengguna akan diarahkan ke halaman registrasi
     */
    public function redeem_normal() {
        $id_user = $this->session->userdata('id_user');
        
        // Validasi form penukaran PIN Normal
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pins/redeem-normal');
        } else {
            $password = $this->input->post('password');
            
            // Verifikasi password pengguna
            $user = $this->UserModel->get_user_by_id($id_user);
            if (!password_verify($password, $user['password'])) {
                $this->session->set_flashdata('error', 'Password salah');
                redirect('pins/redeem-normal');
                return;
            }
            
            // Cek apakah memiliki PIN Normal yang cukup
            $normal_pins = $this->NormalPinModel->count_user_pins($id_user);
            
            if ($normal_pins <= 0) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki PIN Normal yang cukup');
                redirect('pins/redeem-normal');
                return;
            }
            
            // Kurangi 1 PIN Normal dari saldo
            $this->NormalPinModel->use_pin($id_user);
            
            // Simpan informasi untuk proses registrasi
            $this->session->set_userdata('pin_type', 'normal');
            $this->session->set_userdata('pin_id', uniqid());
            
            // Log aktivitas penukaran PIN
            $this->LogModel->create_log([
                'id_user' => $id_user,
                'action' => 'redeem_normal_pin',
                'description' => 'Menukar 1 PIN Normal untuk pendaftaran member baru',
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Lanjutkan ke proses registrasi anggota baru
            $this->session->set_flashdata('success', 'PIN Normal berhasil ditukar. Silakan lengkapi data pendaftaran.');
            redirect('member/register');
        }
    }
    
    /**
     * Menampilkan halaman form penukaran PIN Normal
     * 
     * Halaman ini menampilkan:
     * - Form untuk menukar PIN Normal
     * - Informasi jumlah PIN Normal yang tersedia
     * - Petunjuk penggunaan PIN Normal
     * 
     * Data yang diproses:
     * - Data user lengkap
     * - Jumlah PIN Normal yang tersedia
     */
    public function redeem_normal_form() {
        $id_user = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($id_user);
        
        // Dapatkan jumlah PIN Normal yang tersedia
        $data['normal_pins'] = $this->NormalPinModel->count_user_pins($id_user);
        
        // Load view halaman form penukaran PIN Normal
        $this->load->view('member/pins/redeem_normal', $data);
    }
    
    /**
     * Konfirmasi transfer PIN Normal (AJAX)
     * 
     * Digunakan untuk validasi sebelum transfer PIN Normal:
     * - Memeriksa keberadaan username tujuan
     * - Memeriksa ketersediaan PIN
     * - Mengembalikan data untuk konfirmasi akhir
     * 
     * Respons dalam format JSON untuk pengalaman pengguna yang lebih baik
     * 
     * @return JSON Data validasi transfer PIN Normal
     */
    public function confirm_transfer_normal() {
        $id_user = $this->session->userdata('id_user');
        $role = $this->session->userdata('role');
        $target_username = $this->input->post('target_username');
        $pins = $this->input->post('pins');
        
        // Cek apakah username tujuan ada dalam sistem
        $target_user = $this->UserModel->get_user_by_username($target_username);
        if (!$target_user) {
            echo json_encode(['status' => 'error', 'message' => 'Username tujuan tidak ditemukan']);
            return;
        }
        
        // Cek apakah memiliki PIN yang cukup (kecuali untuk admin)
        if ($role != 'admin') {
            $normal_pins = $this->NormalPinModel->count_user_pins($id_user);
            if ($pins > $normal_pins) {
                echo json_encode(['status' => 'error', 'message' => 'PIN tidak mencukupi']);
                return;
            }
        }
        
        // Siapkan data untuk respons JSON
        $data = [
            'status' => 'success',
            'target_user' => $target_user,
            'pins' => $pins,
            'current_pins' => ($role == 'admin') ? 999999 : $normal_pins
        ];
        
        // Kembalikan data dalam format JSON
        header('Content-Type: application/json');
        echo json_encode($data);
    }
    
    /**
     * Admin memberikan PIN Marketing kepada anggota
     * 
     * Hanya bisa diakses oleh admin untuk keperluan operasional:
     * - Membantu pertumbuhan jaringan
     * - Promosi dan marketing
     * - Memberikan reward kepada member aktif
     * 
     * Karakteristik PIN Marketing:
     * - Tidak menghasilkan komisi untuk siapa pun
     * - Memiliki masa berlaku terbatas (default 7 hari)
     * - Dapat diberikan secara manual oleh admin
     * - Digunakan untuk pendaftaran member baru tanpa komisi
     * 
     * Proses yang dilakukan:
     * 1. Validasi input (username tujuan, jumlah PIN, masa berlaku)
     * 2. Verifikasi password admin
     * 3. Memberikan PIN Marketing ke anggota yang dituju
     * 4. Mencatat riwayat transaksi PIN Marketing
     */
    public function admin_grant_marketing_pins() {
        // Hanya admin yang bisa mengakses fitur ini
        if ($this->session->userdata('role') != 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses');
            redirect('dashboard');
            return;
        }
        
        // Validasi form pemberian PIN Marketing
        $this->form_validation->set_rules('target_username', 'Username Tujuan', 'required');
        $this->form_validation->set_rules('marketing_pins', 'Jumlah PIN Marketing', 'required|numeric|greater_than[0]|integer');
        $this->form_validation->set_rules('expiry_days', 'Masa Berlaku (hari)', 'required|numeric|greater_than[0]|integer');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/marketing-pins');
        } else {
            $target_username = $this->input->post('target_username');
            $marketing_pins = $this->input->post('marketing_pins');
            $expiry_days = $this->input->post('expiry_days');
            $password = $this->input->post('password');
            
            // Verifikasi password admin
            $admin_id = $this->session->userdata('id_user');
            $user = $this->UserModel->get_user_by_id($admin_id);
            if (!password_verify($password, $user['password'])) {
                $this->session->set_flashdata('error', 'Password salah');
                redirect('admin/marketing-pins');
                return;
            }
            
            // Cek apakah username tujuan ada dalam sistem
            $target_user = $this->UserModel->get_user_by_username($target_username);
            if (!$target_user) {
                $this->session->set_flashdata('error', 'Username tujuan tidak ditemukan');
                redirect('admin/marketing-pins');
                return;
            }
            
            // Hitung tanggal kadaluarsa PIN Marketing
            $expiry_date = date('Y-m-d H:i:s', strtotime("+$expiry_days days"));
            
            // Berikan PIN Marketing ke anggota
            $admin_id = $this->session->userdata('id_user');
            $result = $this->MarketingPinModel->grant_pins($admin_id, $target_user['id_user'], $marketing_pins, $expiry_date);
            
            if ($result) {
                // Log aktivitas pemberian PIN Marketing
                $this->LogModel->create_log([
                    'id_user' => $admin_id,
                    'action' => 'grant_marketing_pins',
                    'description' => "Memberikan $marketing_pins PIN Marketing kepada {$target_user['username']} dengan masa berlaku $expiry_days hari",
                    'ip_address' => $this->input->ip_address(),
                    'user_agent' => $this->input->user_agent(),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                $this->session->set_flashdata('success', "Berhasil memberikan $marketing_pins PIN Marketing kepada {$target_user['username']}");
            } else {
                $this->session->set_flashdata('error', 'Gagal memberikan PIN Marketing');
            }
            
            redirect('admin/marketing-pins');
        }
    }
    
    /**
     * Member menukar PIN Marketing untuk pendaftaran
     * 
     * Proses penukaran PIN Marketing meliputi:
     * 1. Verifikasi password pengguna
     * 2. Memastikan memiliki PIN Marketing yang aktif
     * 3. Menyimpan informasi PIN untuk proses registrasi
     * 4. Mengurangi saldo PIN Marketing
     * 5. Mengarahkan ke halaman registrasi
     * 
     * Karakteristik PIN Marketing:
     * - Setiap pendaftaran membutuhkan 1 PIN Marketing
     * - PIN Marketing TIDAK menghasilkan komisi untuk siapa pun
     * - PIN Marketing memiliki masa berlaku terbatas
     * - Digunakan untuk keperluan marketing dan pertumbuhan jaringan
     */
    public function redeem_marketing() {
        $id_user = $this->session->userdata('id_user');
        
        // Validasi form penukaran PIN Marketing
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pins/redeem-marketing');
        } else {
            $password = $this->input->post('password');
            
            // Verifikasi password pengguna
            $user = $this->UserModel->get_user_by_id($id_user);
            if (!password_verify($password, $user['password'])) {
                $this->session->set_flashdata('error', 'Password salah');
                redirect('pins/redeem-marketing');
                return;
            }
            
            // Cek apakah memiliki PIN Marketing yang aktif
            $active_pins = $this->MarketingPinModel->count_active_user_pins($id_user);
            
            if ($active_pins <= 0) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki PIN Marketing yang aktif');
                redirect('pins/redeem-marketing');
                return;
            }
            
            // Ambil 1 PIN Marketing aktif
            $pin = $this->MarketingPinModel->get_active_user_pin($id_user);
            
            // Gunakan PIN Marketing
            $this->MarketingPinModel->use_pin($pin['id_pin']);
            
            // Simpan informasi untuk proses registrasi
            $this->session->set_userdata('pin_type', 'marketing');
            $this->session->set_userdata('pin_id', $pin['id_pin']);
            
            // Log aktivitas penukaran PIN Marketing
            $this->LogModel->create_log([
                'id_user' => $id_user,
                'action' => 'redeem_marketing_pin',
                'description' => 'Menukar 1 PIN Marketing untuk pe
