<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class CommissionController
 * 
 * Controller untuk mengelola sistem komisi dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola komisi harian yang dihasilkan dari pendaftaran dengan PIN Normal
 * - Struktur komisi mengikuti sistem matahari 4 level:
 *   * Level 1: Rp 25.000 per member (sponsor langsung)
 *   * Level 2: Rp 25.000 per member (sponsor dari sponsor)
 *   * Level 3: Rp 25.000 per member (sponsor dari sponsor sponsor)
 *   * Level 4: Rp 10.000 per member (sponsor dari sponsor sponsor sponsor)
 * - Menghitung total potensial penghasilan harian: Rp 455.000
 *   (6×Rp25.000 + 6×Rp25.000 + 5×Rp25.000 + 3×Rp10.000)
 * - Memproses penarikan komisi minimum Rp 50.000 ke akun Dana
 * 
 * Perbedaan penting:
 * - Hanya pendaftaran dengan PIN Normal yang menghasilkan komisi
 * - Pendaftaran dengan PIN Marketing tidak menghasilkan komisi
 * - Komisi dibayarkan otomatis setiap hari jika saldo >= Rp 50.000
 */
class CommissionController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Cek apakah user sudah login sebelum mengakses halaman komisi
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Hanya member biasa yang bisa mengakses halaman ini (admin diarahkan ke dashboard admin)
        if ($this->session->userdata('role') == 'admin') {
            redirect('admin/reports');
        }
        
        // Muat semua model yang diperlukan sesuai ERD terbaru
        $this->load->model('UserModel');
        $this->load->model('CommissionModel');
        $this->load->model('TransactionModel');
        $this->load->model('NetworkModel');
        $this->load->model('NormalPinModel');
        $this->load->library('pagination');
    }
    
    /**
     * Menampilkan halaman utama komisi
     * 
     * Halaman ini menampilkan:
     * - Ringkasan statistik komisi harian berdasarkan level jaringan
     * - Saldo komisi yang belum dibayarkan (pending)
     * - Riwayat komisi dengan pagination (10 data per halaman)
     * - Status penarikan komisi (siap cair jika >= Rp 50.000)
     * 
     * Data yang diproses:
     * - Data user lengkap dari UserModel
     * - Statistik komisi per level (Level 1-4) dari UserModel
     * - Saldo komisi pending dari CommissionModel
     * - Riwayat komisi dengan pagination untuk navigasi
     */
    public function index() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $user = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik komisi berdasarkan struktur jaringan matahari
        $stats = $this->UserModel->get_user_statistics($user_id);
        
        // Dapatkan saldo komisi yang belum dibayarkan (hanya dari pendaftaran PIN Normal)
        $pending_balance = $this->CommissionModel->get_pending_balance($user_id);
        
        // Dapatkan riwayat komisi dengan pagination
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $commissions = $this->CommissionModel->get_commissions($user_id, 10, $page);
        
        // Konfigurasi pagination untuk riwayat komisi
        $config['base_url'] = base_url('commission');
        $config['total_rows'] = $this->CommissionModel->count_commissions($user_id);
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
        
        // Siapkan data lengkap untuk view
        $data = [
            'user' => $user,
            'stats' => $stats,
            'pending_balance' => $pending_balance,
            'commissions' => $commissions,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows']
        ];
        
        // Load view halaman komisi
        $this->load->view('member/commission', $data);
    }

    /**
     * Menampilkan halaman penarikan komisi
     * 
     * Halaman ini berisi form untuk mengajukan penarikan komisi:
     * - Menampilkan saldo komisi yang tersedia untuk ditarik
     * - Menampilkan minimal penarikan (Rp 50.000)
     * - Menampilkan informasi akun Dana yang terdaftar
     * - Menampilkan metode penarikan (melalui akun Dana)
     * 
     * Data yang diproses:
     * - Data user termasuk akun Dana
     * - Statistik komisi per level untuk referensi
     * - Status siap cair jika saldo >= Rp 50.000
     */
    public function withdraws() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap termasuk akun Dana
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik jaringan untuk menampilkan potensi penghasilan
        $data['stats'] = $this->UserModel->get_user_statistics($user_id);
        
        // Load view halaman penarikan komisi
        $this->load->view('member/withdraw', $data);
    }
    
    /**
     * Memproses permintaan penarikan komisi
     * 
     * Proses penarikan komisi harian meliputi:
     * 1. Validasi jumlah penarikan:
     *    - Minimum Rp 50.000
     *    - Tidak melebihi saldo komisi pending
     * 2. Membuat transaksi penarikan di database
     * 3. Memperbarui status komisi menjadi 'paid'
     * 4. Mencatat waktu penarikan dan metode pembayaran
     * 5. Menampilkan notifikasi hasil penarikan
     * 
     * Catatan penting:
     * - Penarikan komisi diproses langsung (bukan status pending)
     * - Komisi hanya berasal dari pendaftaran dengan PIN Normal
     * - PIN Marketing tidak menghasilkan komisi untuk penarikan
     */
    public function withdraw() {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('amount', 'Jumlah Penarikan', 'required|numeric|greater_than[0]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('commission/withdraws');
        } else {
            $user_id = $this->session->userdata('id_user');
            $pending_balance = $this->CommissionModel->get_pending_balance($user_id);
            $amount = $this->input->post('amount');
            
            // Validasi jumlah penarikan
            if ($amount > $pending_balance) {
                $this->session->set_flashdata('error', 'Saldo tidak mencukupi untuk penarikan');
                redirect('commission/withdraws');
            }
            
            if ($amount < 50000) {
                $this->session->set_flashdata('error', 'Minimal penarikan adalah Rp 50.000');
                redirect('commission/withdraws');
            }
            
            // Mulai transaksi database untuk memastikan konsistensi data
            $this->db->trans_start();
            
            try {
                // Buat ID transaksi unik
                $transaction_id = 'trx_' . bin2hex(random_bytes(16));
                
                // Buat transaksi penarikan
                $this->TransactionModel->create_transaction([
                    'id_transaction' => $transaction_id,
                    'id_user' => $user_id,
                    'amount' => $amount,
                    'transaction_type' => 'withdrawal',
                    'status' => 'pending',
                    'description' => 'Permintaan penarikan komisi harian'
                ]);
                
                // Update status komisi menjadi 'paid' untuk komisi yang ditarik
                $this->CommissionModel->mark_commissions_as_paid($user_id, $amount);
                
                $this->db->trans_complete();
                
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception('Gagal memproses transaksi penarikan');
                }
                
                // Log aktivitas penarikan
                $this->load->model('LogModel');
                $this->LogModel->create_log([
                    'id_user' => $user_id,
                    'action' => 'withdrawal',
                    'description' => 'Penarikan komisi sebesar Rp ' . number_format($amount, 0, ',', '.'),
                    'ip_address' => $this->input->ip_address(),
                    'user_agent' => $this->input->user_agent(),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                $this->session->set_flashdata('success', 'Permintaan penarikan berhasil diajukan. Komisi akan diproses ke akun Dana Anda.');
                
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', 'Error penarikan komisi: ' . $e->getMessage());
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat memproses penarikan: ' . $e->getMessage());
            }
            
            redirect('commission/withdraws');
        }
    }
    
    /**
     * Menampilkan riwayat penarikan komisi
     * 
     * Halaman ini menampilkan seluruh histori penarikan komisi:
     * - Tanggal dan waktu penarikan
     * - Jumlah yang ditarik
     * - Status penarikan (pending/diproses/selesai)
     * - Metode pembayaran (akun Dana)
     * - Waktu pemrosesan (untuk penarikan yang selesai)
     * 
     * Data yang diproses:
     * - Data user lengkap termasuk akun Dana
     * - Statistik jaringan untuk konteks
     * - Riwayat transaksi penarikan dari TransactionModel
     * - Menggunakan pagination jika data banyak
     */
    public function history() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik user untuk tampilan
        $data['stats'] = $this->UserModel->get_user_statistics($user_id);
        
        // Dapatkan riwayat penarikan komisi
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['withdraw_history'] = $this->TransactionModel->get_withdraw_history($user_id, 10, $page);
        
        // Konfigurasi pagination untuk riwayat penarikan
        $config['base_url'] = base_url('commission/history');
        $config['total_rows'] = $this->TransactionModel->count_withdraw_history($user_id);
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
        $data['pagination'] = $this->pagination->create_links();
        
        // Load view halaman riwayat penarikan
        $this->load->view('member/withdraw_history', $data);
    }
    
    /**
     * Menampilkan halaman komisi harian (bonus otomatis)
     * 
     * Halaman ini menampilkan detail komisi harian yang akan dibayarkan:
     * - Total komisi hari ini dari semua level
     * - Detail komisi per level (Level 1-4)
     * - Status ketersediaan penarikan (Siap Cair jika >= Rp 50.000)
     * - Informasi jadwal pembayaran (harian/otomatis)
     * 
     * Data yang diproses:
     * - Data user lengkap
     * - Total komisi hari ini
     * - Komisi per level jaringan
     * - Status penarikan saat ini
     */
    public function daily_bonus() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik komisi khusus untuk bonus harian
        $data['stats'] = $this->UserModel->get_daily_commission_stats($user_id);
        
        // Dapatkan saldo komisi yang tersedia untuk ditarik
        $data['pending_balance'] = $this->CommissionModel->get_pending_balance($user_id);
        
        // Load view halaman bonus harian
        $this->load->view('member/daily_bonus', $data);
    }
}
