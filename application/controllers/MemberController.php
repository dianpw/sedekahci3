<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class MemberController
 * 
 * Controller untuk mengelola fitur anggota dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola PIN Normal dan PIN Marketing untuk pendaftaran
 * - Struktur jaringan mengikuti sistem matahari 4 level:
 *   * Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 *   * Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 *   * Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 *   * Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * - Total potensial penghasilan harian: Rp 455.000
 * - PIN Normal menghasilkan komisi untuk upline (Level 1-4)
 * - PIN Marketing tidak menghasilkan komisi (untuk keperluan marketing)
 * - Admin fee Rp 15.000 per pendaftaran dengan PIN Normal
 */
class MemberController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Cek apakah user sudah login sebelum mengakses halaman anggota
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Hanya member dan admin yang bisa mengakses halaman ini
        if ($this->session->userdata('role') != 'member' && $this->session->userdata('role') != 'admin') {
            redirect('dashboard');
        }
        
        // Muat semua model yang diperlukan sesuai ERD terbaru
        $this->load->model('UserModel');
        $this->load->model('CommissionModel');
        $this->load->model('NetworkModel');
        $this->load->model('TransactionModel');
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
        $this->load->model('ProductModel');
    }
    
    /**
     * Menampilkan halaman dashboard anggota
     * 
     * Halaman utama menampilkan statistik jaringan matahari:
     * - Total member di setiap level (Level 1-4)
     * - Total omset per level berdasarkan komisi
     * - Saldo komisi yang belum dibayarkan (minimal Rp 50.000 untuk penarikan)
     * - 5 transaksi terbaru untuk pemantauan
     * 
     * Data yang diproses:
     * - Data user lengkap termasuk akun Dana
     * - Statistik jaringan per level untuk visualisasi potensi penghasilan
     * - Saldo komisi pending yang siap ditarik
     * - Riwayat transaksi untuk referensi
     */
    public function index() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik jaringan per level (Level 1-4)
        $data['stats'] = $this->UserModel->get_user_statistics($user_id);
        
        // Dapatkan saldo komisi yang belum dibayarkan (hanya dari PIN Normal)
        $data['pending_balance'] = $this->CommissionModel->get_pending_balance($user_id);
        
        // Dapatkan 5 transaksi terbaru untuk riwayat
        $data['recent_transactions'] = $this->TransactionModel->get_transaction_history($user_id, 5, 0);
        
        // Dapatkan struktur jaringan untuk visualisasi
        $data['network'] = $this->NetworkModel->get_network_structure($user_id);
        
        // Load view dashboard member
        $this->load->view('member/dashboard', $data);
    }

    /**
     * Menampilkan daftar semua member dalam jaringan
     * 
     * Halaman ini menampilkan struktur jaringan matahari lengkap:
     * - Member Level 1: Sponsor langsung (6 posisi)
     * - Member Level 2: Sponsor dari sponsor (6 posisi)
     * - Member Level 3: Sponsor dari sponsor sponsor (5 posisi)
     * - Member Level 4: Sponsor dari sponsor sponsor sponsor (3 posisi)
     * 
     * Data yang ditampilkan per member:
     * - ID member (format SED-XXXXXX)
     * - Nama lengkap dan username
     * - Level dalam struktur jaringan
     * - Tanggal bergabung
     * - Jenis PIN yang digunakan (Normal/Marketing)
     */
    public function members() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik jaringan untuk informasi tambahan
        $data['stats'] = $this->UserModel->get_user_statistics($user_id);
        
        // Dapatkan struktur jaringan lengkap untuk visualisasi
        $data['network'] = $this->NetworkModel->get_network_structure($user_id);
        
        $this->load->view('member/members', $data);
    }
    
    /**
     * Menampilkan halaman pendaftaran member baru
     * 
     * Halaman ini menyediakan dua opsi pendaftaran:
     * 1. Dengan PIN Normal:
     *    - Biaya pendaftaran Rp 100.000
     *    - Admin fee Rp 15.000 ke akun admin
     *    - Memberikan komisi ke sponsor/upline (Level 1-4)
     *    - Hanya bisa didaftarkan oleh member yang memiliki PIN Normal
     * 2. Dengan PIN Marketing:
     *    - Tidak ada biaya pendaftaran
     *    - Tidak memberikan komisi ke siapa pun
     *    - Dikeluarkan oleh admin dengan masa berlaku terbatas
     *    - Bisa didaftarkan oleh admin atau member yang diberi PIN Marketing
     * 
     * Data yang ditampilkan:
     * - Informasi sponsor yang merekrut
     * - Jumlah PIN Normal yang dimiliki
     * - Jumlah PIN Marketing yang dimiliki
     * - Panduan penggunaan kedua jenis PIN
     */
    public function register() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data sponsor (user yang sedang login)
        $data['sponsor'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan jumlah PIN yang dimiliki sponsor
        $data['normal_pins'] = $this->NormalPinModel->count_user_pins($user_id);
        $data['marketing_pins'] = $this->MarketingPinModel->count_user_pins($user_id);
        
        $this->load->view('member/register', $data);
    }
    
    /**
     * Memproses pendaftaran member baru
     * 
     * Proses pendaftaran berbeda berdasarkan jenis PIN yang digunakan:
     * 
     * Jika PIN Normal:
     * 1. Validasi data formulir dan ketersediaan PIN
     * 2. Membuat user baru dengan format ID SED-XXXXXX
     * 3. Membuat transaksi pendaftaran (Rp 100.000)
     * 4. Mencatat admin fee (Rp 15.000 ke akun admin)
     * 5. Membangun struktur jaringan matahari 4 level
     * 6. Menghitung komisi untuk sponsor/upline (Level 1-4)
     * 7. Mengurangi saldo PIN Normal sponsor
     * 
     * Jika PIN Marketing:
     * 1. Validasi data formulir dan ketersediaan PIN Marketing
     * 2. Membuat user baru dengan format ID SED-XXXXXX
     * 3. Membangun struktur jaringan tanpa komisi
     * 4. Mengurangi saldo PIN Marketing sponsor
     * 5. Mencatat transaksi pendaftaran marketing
     * 
     * Proses umum untuk kedua jenis PIN:
     * - Memberikan akses ke semua produk digital
     * - Menggunakan transaksi database untuk menjaga konsistensi
     * - Mencatat log aktivitas untuk audit
     * - Mendukung pendaftaran melalui AJAX atau form biasa
     */
    public function process_registration() {
		$is_ajax = $this->input->is_ajax_request();
		
		// Siapkan respons standar
		$response = [
			'success' => false,
			'message' => 'Terjadi kesalahan saat memproses data',
			'csrf_token_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash()
		];
		
		if ($is_ajax) {
			header('Content-Type: application/json');
		}
		
		try {
			$this->load->library('form_validation');
			
			$this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('phone', 'Nomor Telepon', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('dana_account', 'Akun Dana', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			
			if ($this->form_validation->run() == FALSE) {
				$errors = validation_errors();
				
				$response['message'] = $errors;
				
				if ($is_ajax) {
					echo json_encode($response);
					exit;
				}
				
				$this->session->set_flashdata('error', $errors);
				redirect('member/register');
			} else {
				$this->load->model('TransactionModel');
				$this->load->model('NetworkModel');
				$this->load->model('CommissionModel');
				$this->load->model('ProductModel');
				$this->load->model('NormalPinModel'); // Tambahkan model ini
				$this->load->model('MarketingPinModel'); // Tambahkan model ini
				
				$user_id = $this->session->userdata('id_user');
				$sponsor_id = $user_id;
				
				$data = [
					'full_name' => $this->input->post('full_name'),
					'phone' => $this->input->post('phone'),
					'email' => $this->input->post('email'),
					'dana_account' => $this->input->post('dana_account'),
					'password' => $this->input->post('password'),
					'sponsor_id' => $sponsor_id
				];
				
				// Mulai transaksi database
				$this->db->trans_start();
				
				try {
					// Buat user baru
					$new_user_id = $this->UserModel->create_user($data);
					
					if (!$new_user_id) {
						throw new Exception('Gagal membuat user baru');
					}
					
					// Cek jenis PIN yang digunakan
					$pin_type = $this->session->userdata('pin_type');
					
					if ($pin_type == 'normal') {
						// Buat transaksi pendaftaran dengan PIN Normal
						$transaction_id = 'trx_' . bin2hex(random_bytes(8));
						$this->TransactionModel->create_transaction([
							'id_transaction' => $transaction_id,
							'id_user' => $new_user_id,
							'amount' => 100000,
							'transaction_type' => 'registration',
							'status' => 'success',
							'description' => 'Pendaftaran dengan PIN Normal',
							'pin_type' => 'normal'
						]);
						
						// Bangun struktur jaringan
						$this->NetworkModel->build_network_structure($new_user_id, $sponsor_id);
						
						// Dapatkan path jaringan
						$network_path = $this->NetworkModel->get_network_path($new_user_id);
						
						// Proses komisi untuk upline
						$this->CommissionModel->process_registration_commission($transaction_id, $new_user_id, $network_path);
						
						// Kurangi PIN Normal dari sponsor
						$this->NormalPinModel->use_pin($sponsor_id);
					} else {
						// Buat transaksi pendaftaran dengan PIN Marketing
						$transaction_id = 'trx_' . bin2hex(random_bytes(8));
						$this->TransactionModel->create_transaction([
							'id_transaction' => $transaction_id,
							'id_user' => $new_user_id,
							'amount' => 0,
							'transaction_type' => 'registration',
							'status' => 'success',
							'description' => 'Pendaftaran dengan PIN Marketing',
							'pin_type' => 'marketing'
						]);
						
						// Bangun struktur jaringan tanpa komisi
						$this->NetworkModel->build_network_structure_with_marketing_pin($new_user_id, $sponsor_id);
						
						// Kurangi PIN Marketing dari sponsor
						$this->MarketingPinModel->use_marketing_pin($sponsor_id);
					}
					
					// Berikan akses produk
					$products = $this->ProductModel->get_all_products();
					if (!is_array($products) || empty($products)) {
						log_message('error', 'Tidak ada produk yang tersedia untuk member baru');
					} else {
						$product_ids = array_column($products, 'id_product');
						$this->ProductModel->grant_product_access($new_user_id, $product_ids);
					}
					
					// Log aktivitas
					$this->log_activity($user_id, 'registration', 'Merekrut member baru: ' . $this->input->post('full_name'));
					
					// Commit transaksi
					$this->db->trans_complete();
					
					if ($this->db->trans_status() === FALSE) {
						throw new Exception('Transaksi database gagal');
					}
					
					$response['success'] = true;
					$response['message'] = 'Pendaftaran member baru berhasil';
					
					if ($is_ajax) {
						echo json_encode($response);
						exit;
					}
					
					$this->session->set_flashdata('success', 'Pendaftaran member baru berhasil');
					redirect('member');
					
				} catch (Exception $e) {
					$this->db->trans_rollback();
					log_message('error', 'Error pendaftaran member: ' . $e->getMessage());
					
					$response['message'] = 'Terjadi kesalahan: ' . $e->getMessage();
					
					if ($is_ajax) {
						echo json_encode($response);
						exit;
					}
					
					$this->session->set_flashdata('error', $response['message']);
					redirect('member/register');
				}
			}
		} catch (Exception $e) {
			log_message('error', 'Error kritis pendaftaran member: ' . $e->getMessage());
			
			$response['message'] = 'Terjadi kesalahan kritis: ' . $e->getMessage();
			
			if ($is_ajax) {
				echo json_encode($response);
				exit;
			}
			
			$this->session->set_flashdata('error', $response['message']);
			redirect('member/register');
		}
	}

    /**
     * Menampilkan halaman profil anggota
     * 
     * Halaman profil menampilkan informasi lengkap anggota:
     * - Data personal (nama, nomor telepon, email, akun Dana)
     * - Status PIN (jumlah PIN Normal dan PIN Marketing yang dimiliki)
     * - Statistik jaringan (member per level, total jaringan)
     * - Total penghasilan dari komisi
     * 
     * Informasi penting yang ditampilkan:
     * - Akun Dana yang terdaftar untuk penarikan komisi
     * - Jumlah PIN Normal dan PIN Marketing yang tersedia
     * - Total member di jaringan pribadi
     * - Potensi penghasilan harian berdasarkan struktur jaringan
     */
    public function profile() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan jumlah PIN yang dimiliki
        $data['pin_stats'] = [
            'normal_pins' => $this->NormalPinModel->count_user_pins($user_id),
            'marketing_pins' => $this->MarketingPinModel->count_user_pins($user_id)
        ];
        
        // Dapatkan statistik jaringan (member per level, total komisi, dll)
        $data['stats'] = $this->UserModel->get_user_statistics($user_id);
        
        $this->load->view('member/profile', $data);
    }

    /**
     * Memperbarui informasi profil anggota
     * 
     * Proses pembaruan profil meliputi:
     * - Nama lengkap, nomor telepon, dan email
     * - Akun Dana untuk penarikan komisi
     * - Password (opsional, minimal 6 karakter)
     * 
     * Validasi yang dilakukan:
     * - Nama lengkap harus diisi
     * - Nomor telepon harus diisi
     * - Email harus valid dan unik
     * - Akun Dana harus diisi (format nomor telepon)
     * - Password minimal 6 karakter jika diubah
     * 
     * Setelah pembaruan berhasil:
     * - Session user diperbarui dengan data terbaru
     * - Log aktivitas pembaruan profil dicatat
     * - Notifikasi keberhasilan ditampilkan
     */
    public function update_profile() {
        $user_id = $this->session->userdata('id_user');
        
        // Validasi form sebelum memperbarui profil
        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('dana_account', 'Akun Dana', 'required');
        $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('member/profile');
        } else {
            $data = [
                'full_name' => $this->input->post('full_name'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'dana_account' => $this->input->post('dana_account')
       