<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class UserModel
 * 
 * Model untuk mengelola data pengguna dalam Program Sedekah.
 * 
 * Sesuai ERD dan DFD terbaru, UserModel mengelola:
 * - Autentikasi pengguna dengan sistem keamanan yang kuat
 * - Profil pengguna lengkap dengan akun Dana untuk penarikan komisi
 * - Struktur jaringan 4 level (Level 1-4) sistem matahari unlimited titik
 * - Jenis PIN (PIN Normal dan PIN Marketing) untuk pendaftaran member
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - PIN Normal: Menghasilkan komisi harian untuk upline (Level 1-4)
 *   * Level 1-3: Rp 25.000 per member
 *   * Level 4: Rp 10.000 per member
 * - PIN Marketing: Tidak menghasilkan komisi (hanya untuk pertumbuhan jaringan)
 * - Admin fee Rp 15.000 per pendaftaran dengan PIN Normal
 */
class UserModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Memverifikasi kredensial login pengguna
     * 
     * Proses verifikasi meliputi:
     * 1. Pencocokan username dengan database
     * 2. Verifikasi password menggunakan password_verify()
     * 3. Memeriksa status akun (aktif/tidak aktif)
     * 4. Mengembalikan data lengkap termasuk jenis PIN yang dimiliki
     * 
     * Keamanan:
     * - Password disimpan dengan hashing (PASSWORD_DEFAULT)
     * - Session login memuat data minimal untuk keamanan
     * - Status akun diperiksa sebelum mengizinkan akses
     * 
     * @param string $username Username pengguna
     * @param string $password Password pengguna
     * @return array|bool Data pengguna jika berhasil, atau array error jika gagal
     */
    public function login($username, $password) {
        $this->db->select('u.id_user, u.username, u.role, u.is_active, u.password, u.pin_type, 
                          up.full_name, up.dana_account, up.phone, up.email');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('u.username', $username);
        $this->db->where('u.deleted_at IS NULL');
        $query = $this->db->get();
        
        if ($query->num_rows() == 1) {
            $user = $query->row_array();
            
            // Periksa apakah password valid sebelum memverifikasi
            if (empty($user['password'])) {
                return ['error' => 'invalid_password'];
            }
            
            // Gunakan password_verify untuk memeriksa kecocokan password
            if (password_verify($password, $user['password'])) {
                if ($user['is_active'] == 0) {
                    return ['error' => 'inactive'];
                }
                
                // Periksa masa berlaku PIN Marketing untuk user dengan PIN Marketing
                if ($user['pin_type'] == 'marketing' && $user['empty_points_expiry'] && strtotime($user['empty_points_expiry']) < time()) {
                    // Reset PIN Marketing yang expired
                    $this->db->set('empty_points', 0);
                    $this->db->set('empty_points_expiry', NULL);
                    $this->db->where('id_user', $user['id_user']);
                    $this->db->update('users');
                    
                    $user['empty_points'] = 0;
                    $user['empty_points_expiry'] = NULL;
                }
                
                // Hapus password dari hasil sebelum dikembalikan
                unset($user['password']);
                return $user;
            }
            return ['error' => 'password'];
        }
        return ['error' => 'username'];
    }
    
    /**
     * Membuat user baru dalam sistem
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Menghasilkan ID user unik dengan format usr_[16-byte hex]
     * - Username dengan format SED_XXXXXX (unik dan menarik)
     * - Membuat entri di tabel users dan user_profiles
     * - Mengatur jenis PIN berdasarkan sponsor atau admin
     * 
     * Perbedaan berdasarkan jenis PIN:
     * - PIN Normal: Memberikan 1 poin reguler untuk sponsor
     * - PIN Marketing: Tidak memberikan komisi, hanya untuk pertumbuhan jaringan
     * 
     * @param array $data Data pengguna baru dengan format:
     *   [
     *     'full_name' => string,
     *     'phone' => string,
     *     'email' => string,
     *     'dana_account' => string,
     *     'password' => string,
     *     'sponsor_id' => string|null,
     *     'pin_type' => 'normal'|'marketing'
     *   ]
     * @return string|bool ID user yang dibuat, false jika gagal
     */
    public function create_user($data) {
        $this->db->trans_start();
        
        try {
            $id_user = 'usr_' . bin2hex(random_bytes(8)); // ID lebih pendek sesuai ERD
            $username = $this->generate_username();
            
            // Cek apakah username sudah ada
            while ($this->username_exists($username)) {
                $username = $this->generate_username();
            }
            
            // Tentukan jenis PIN berdasarkan sponsor atau admin
            $pin_type = isset($data['pin_type']) ? $data['pin_type'] : 'normal';
            
            // Persiapan data untuk tabel users
            $user_data = [
                'id_user' => $id_user,
                'username' => $username,
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $data['sponsor_id'] ?? null,
                'pin_type' => $pin_type,
                'points' => $pin_type == 'normal' ? 1 : 0, // PIN Normal dapat 1 poin
                'empty_points' => $pin_type == 'marketing' ? 1 : 0, // PIN Marketing dapat 1 poin marketing
                'empty_points_expiry' => $pin_type == 'marketing' ? date('Y-m-d H:i:s', strtotime('+7 days')) : NULL,
                'created_at' => date('Y-m-d H:i:s'),
                'is_active' => 1
            ];
            
            // Persiapan data untuk tabel user_profiles
            $profile_data = [
                'id_user_profile' => 'prf_' . bin2hex(random_bytes(8)),
                'id_user' => $id_user,
                'full_name' => $data['full_name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'dana_account' => $data['dana_account'],
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Simpan data ke database
            $this->db->insert('users', $user_data);
            $this->db->insert('user_profiles', $profile_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal membuat user baru');
            }
            
            return $id_user;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error create_user: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate username dengan format SED_XXXXXX
     * 
     * Format username mengikuti pola yang ditentukan dalam Program Sedekah:
     * SED_ diikuti oleh 6 karakter alfanumerik (huruf kapital dan angka)
     * 
     * @return string Username yang dihasilkan
     */
    private function generate_username() {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $randomString = 'SED_';
        for ($i = 0; $i < 6; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $randomString;
    }
    
    /**
     * Cek apakah username sudah digunakan
     * 
     * Memeriksa keunikan username sebelum membuat akun baru
     * Hanya memeriksa username yang masih aktif (deleted_at IS NULL)
     * 
     * @param string $username Username yang akan dicek
     * @return bool True jika username sudah ada, false jika belum
     */
    private function username_exists($username) {
        $this->db->where('username', $username);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get('users');
        return $query->num_rows() > 0;
    }
    
    /**
     * Dapatkan daftar semua member dengan pagination
     * 
     * Digunakan untuk menampilkan daftar anggota dalam sistem
     * Menampilkan informasi lengkap termasuk jenis PIN yang digunakan
     * 
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array data member
     */
    public function get_all_members($limit = 10, $offset = 0) {
        $this->db->select('u.id_user, u.username, u.created_at, u.is_active, u.pin_type, 
                          up.full_name, up.phone, up.dana_account');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('u.role', 'member');
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('u.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * Dapatkan data lengkap user berdasarkan ID
     * 
     * Menggabungkan data dari tabel users dan user_profiles
     * Termasuk informasi PIN dan status account
     * 
     * @param string $user_id ID user yang akan diambil
     * @return array|bool Data user jika ditemukan, false jika tidak
     */
    public function get_user_by_id($user_id) {
        $this->db->select('u.id_user, u.username, u.role, u.created_at, u.is_active, u.pin_type, 
                          u.points, u.empty_points, u.empty_points_expiry,
                          up.full_name, up.phone, up.email, up.dana_account');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('u.id_user', $user_id);
        $this->db->where('u.deleted_at IS NULL');
        $query = $this->db->get();
        
        if ($query->num_rows() == 1) {
            $user = $query->row_array();
            
            // Cek dan reset PIN Marketing yang expired
            if ($user['pin_type'] == 'marketing' && $user['empty_points_expiry'] && strtotime($user['empty_points_expiry']) < time()) {
                $this->db->set('empty_points', 0);
                $this->db->set('empty_points_expiry', NULL);
                $this->db->where('id_user', $user_id);
                $this->db->update('users');
                
                $user['empty_points'] = 0;
                $user['empty_points_expiry'] = NULL;
            }
            
            return $user;
        }
        
        return false;
    }
    
    /**
     * Dapatkan data user berdasarkan username
     * 
     * Menggabungkan data dari tabel users dan user_profiles
     * Hanya mengambil data user yang masih aktif (deleted_at IS NULL)
     * 
     * @param string $username Username yang akan dicari
     * @return array|bool Data user jika ditemukan, false jika tidak
     */
    public function get_user_by_username($username) {
        $this->db->select('u.*, up.*');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('u.username', $username);
        $this->db->where('u.deleted_at IS NULL');
        $query = $this->db->get();
        
        return $query->num_rows() > 0 ? $query->row_array() : false;
    }
    
    /**
     * Dapatkan semua member dari sponsor tertentu
     * 
     * Digunakan untuk melihat jaringan langsung dari seorang sponsor
     * Menampilkan informasi lengkap termasuk jenis PIN yang digunakan
     * 
     * @param string $sponsor_id ID sponsor yang akan dicek
     * @return array Array data member dari sponsor tersebut
     */
    public function get_members_by_sponsor($sponsor_id) {
        $this->db->select('u.id_user, u.username, u.pin_type, u.created_at, 
                          up.full_name, up.phone, up.dana_account');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('u.sponsor_id', $sponsor_id);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('u.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Update profil user
     * 
     * Hanya mengupdate data profil di tabel user_profiles
     * Tidak mengupdate data login, role, atau PIN
     * 
     * @param string $id_user ID user yang akan diupdate
     * @param array $data Data profil yang baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function update_profile($id_user, $data) {
        $this->db->where('id_user', $id_user);
        return $this->db->update('user_profiles', [
            'full_name' => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'dana_account' => $data['dana_account'],
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Soft delete user (non-aktifkan akun)
     * 
     * Mengubah status akun menjadi tidak aktif tanpa menghapus data
     * Mencegah pengguna login dan mengakses sistem
     * 
     * @param string $id_user ID user yang akan dinonaktifkan
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete_user($id_user) {
        return $this->db->update('users', [
            'deleted_at' => date('Y-m-d H:i:s'),
            'is_active' => 0
        ], ['id_user' => $id_user]);
    }

    /**
     * Update atau buat profil user
     * 
     * Jika profil sudah ada, lakukan update
     * Jika profil belum ada, buat profil baru
     * 
     * @param string $user_id ID user yang akan diupdate
     * @param array $data Data profil yang baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function update_user($user_id, $data) {
        // Cek apakah profil pengguna sudah ada
        $profile = $this->db->get_where('user_profiles', ['id_user' => $user_id])->row_array();
        
        $profile_data = [
            'full_name' => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'dana_account' => $data['dana_account'],
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($profile) {
            // Update profil yang sudah ada
            $this->db->where('id_user', $user_id);
            return $this->db->update('user_profiles', $profile_data);
        } else {
            // Buat profil baru jika belum ada
            $profile_data['id_user_profile'] = 'uprof_' . bin2hex(random_bytes(8)); // ID lebih pendek
            $profile_data['id_user'] = $user_id;
            $profile_data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('user_profiles', $profile_data);
        }
    }

    /**
     * Dapatkan statistik user untuk sistem komisi
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Menghitung total komisi yang diperoleh dari PIN Normal
     * - Menghitung total penarikan komisi via akun Dana
     * - Menghitung jumlah member di setiap level jaringan
     * - Menampilkan potensi penghasilan harian maksimum
     * 
     * Struktur jaringan:
     * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
     * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
     * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
     * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
     * - Total potensial penghasilan: Rp 455.000
     * 
     * @param string $user_id ID user yang akan dihitung statistiknya
     * @return array Array statistik user dengan format terstruktur
     */
    public function get_user_statistics($user_id) {
        // Dapatkan total komisi yang diperoleh
        $this->db->select('SUM(amount) as total_earned');
        $this->db->from('commissions');
        $this->db->where('id_user', $user_id);
        $query = $this->db->get();
        $total_earned = $query->row()->total_earned ?: 0;
        
        // Dapatkan total komisi yang sudah ditarik
        $this->db->select('SUM(amount) as total_withdrawn');
        $this->db->from('transactions');
        $this->db->where('id_user', $user_id);
        $this->db->where('transaction_type', 'withdrawal');
        $this->db->where('status', 'success');
        $query = $this->db->get();
        
        $total_withdrawn = $query->row()->total_withdrawn;
        if ($total_withdrawn === null || $total_withdrawn === '') {
            $total_withdrawn = 0;
        }
        
        // Dapatkan total komisi yang masih pending
        $this->db->select('SUM(amount) as total_pending');
        $this->db->from('commissions');
        $this->db->where('id_user', $user_id);
        $this->db->where('status', 'pending');
        $query = $this->db->get();
        
        $total_pending = $query->row()->total_pending;
        if ($total_pending === null || $total_pending === '') {
            $total_pending = 0;
        }
        
        // Dapatkan jumlah member di setiap level
        $this->load->model('NetworkModel');
        $level1 = 0;
        $level2 = 0;
        $level3 = 0;
        $level4 = 0;
        
        if ($this->db->table_exists('networks')) {
            $level1 = $this->NetworkModel->get_network_members_count($user_id, 1) ?: 0;
            $level2 = $this->NetworkModel->get_network_members_count($user_id, 2) ?: 0;
            $level3 = $this->NetworkModel->get_network_members_count($user_id, 3) ?: 0;
            $level4 = $this->NetworkModel->get_network_members_count($user_id, 4) ?: 0;
        }
        
        // Hitung total member
        $total_members = $level1 + $level2 + $level3 + $level4;
        
        // Hitung total anggota langsung
        $direct_members = $this->db->where('sponsor_id', $user_id)->count_all_results('users');
        
        // Hitung potensial penghasilan per level
        $potential_income = [
            'level1' => min($level1, 6) * 25000,
            'level2' => min($level2, 6) * 25000,
            'level3' => min($level3, 5) * 25000,
            'level4' => min($level4, 3) * 10000
        ];
        
        return [
            'total_earned' => (float)$total_earned,
            'total_withdrawn' => (float)$total_withdrawn,
            'total_pending' => (float)$total_pending,
            'level1_members' => (int)$level1,
            'level2_members' => (int)$level2,
            'level3_members' => (int)$level3,
            'level4_members' => (int)$level4,
            'total_members' => (int)$total_members,
            'direct_members' => (int)$direct_members,
            'potential_income' => $potential_income,
            'total_potential' => array_sum($potential_income)
        ];
    }

    /**
     * Dapatkan semua user yang bisa menjadi sponsor
     * 
     * Hanya mengambil user dengan role member atau admin yang aktif
     * Digunakan saat pendaftaran anggota baru untuk memilih sponsor
     * 
     * @return array Array user yang bisa menjadi sponsor
     */
    public function get_all_sponsors() {
        $this->db->select('u.id_user, u.username, up.full_name');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->group_start();
        $this->db->where('u.role', 'member');
        $this->db->or_where('u.role', 'admin');
        $this->db->group_end();
        $this->db->where('u.is_active', 1);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('u.created_at', 'ASC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Hitung semua member dalam sistem
     * 
     * Digunakan untuk pagination pada halaman daftar member
     * 
     * @return int Jumlah total member aktif
     */
    public function count_members() {
        $this->db->where('role', 'member');
        $this->db->where('deleted_at IS NULL');
        return $this->db->count_all_results('users');
    }
    
    /**
     * Dapatkan semua member aktif
     * 
     * Digunakan untuk dropdown pemilihan sponsor atau transfer PIN
     * 
     * @return array Array member aktif dengan ID dan nama
     */
    public function get_all_active_members() {
        $this->db->select('u.id_user, u.username, up.full_name');
        $this->db->from('users u');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('u.role', 'member');
        $this->db->where('u.is_active', 1);
        $this->db->where('u.deleted_at IS NULL');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan statistik jaringan harian untuk admin
     * 
     * Digunakan untuk dashboard admin dan laporan harian
     * 
     * @return array Array statistik jaringan harian
     */
    public function get_daily_network_stats() {
        $today_start = date('Y-m-d 00:00:00');
        $today_end = date('Y-m-d 23:59:59');
        
        $stats = [
            'total_members_today' => 0,
            'normal_pins_used' => 0,
            'marketing_pins_used' => 0,
            'total_income' => 0
        ];
        
        // Total member baru hari ini
        $this->db->where('created_at >=', $today_start);
        $this->db->where('created_at <=', $today_end);
        $this->db->where('deleted_at IS NULL');
        $stats['total_members_today'] = $this->db->count_all_results('users');
        
        // PIN Normal yang digunakan hari ini
        $this->db->where('created_at >=', $today_start);
        $this->db->where('created_at <=', $today_end);
        $this->db->where('pin_type', 'normal');
        $this->db->where('deleted_at IS NULL');
        $stats['normal_pins_used'] = $this->db->count_all_results('users');
        
        // PIN Marketing yang digunakan hari ini
        $this->db->where('created_at >=', $today_start);
        $this->db->where('created_at <=', $today_end);
        $this->db->where('pin_type', 'marketing');
        $this->db->where('deleted_at IS NULL');
        $stats['marketing_pins_used'] = $this->db->count_all_results('users');
        
        // Total income (admin fee dari PIN Normal)
        $stats['total_income'] = $stats['normal_pins_used'] * 15000;
        
        return $stats;
    }
    
    /**
     * Mendapatkan ID admin utama
     * 
     * Digunakan untuk transaksi admin fee dan laporan keuangan
     * 
     * @return string|null ID admin utama jika ditemukan
     */
    public function get_main_admin_id() {
        $this->db->select('id_user');
        $this->db->from('users');
        $this->db->where('role', 'admin');
        $this->db->order_by('created_at', 'ASC');
        $this->db->limit(1);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row()->id_user;
        }
        
        return null;
    }
}
