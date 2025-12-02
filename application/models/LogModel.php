<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class LogModel
 * 
 * Model untuk mengelola log aktivitas dalam Program Sedekah.
 * 
 * Sesuai dengan ERD dan DFD terbaru, LogModel mencatat seluruh aktivitas kritis:
 * - Login/logout pengguna
 * - Pembuatan member baru (PIN Normal dan Marketing)
 * - Transfer dan penggunaan PIN (Normal dan Marketing)
 * - Penarikan komisi harian
 * - Transaksi admin fee
 * - Cron job activities (pembayaran komisi otomatis, pengecekan PIN kadaluarsa)
 * - Aktivitas sistem kritis (backup, maintenance)
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Setiap transaksi pendaftaran member baru di-log untuk audit
 * - Setiap pembayaran komisi harian di-log untuk transparansi
 * - Setiap penggunaan PIN Normal/Marketing di-log untuk tracking
 * - Log digunakan untuk analisis pertumbuhan jaringan dan troubleshooting
 * 
 * Struktur tabel logs sesuai ERD terbaru memiliki kolom:
 * - id_log (PK): Identifier unik untuk setiap log
 * - id_user (FK): ID pengguna yang melakukan aktivitas
 * - admin_id (FK): ID admin jika aktivitas oleh admin
 * - id_withdrawal (FK): ID transaksi penarikan jika terkait
 * - action: Jenis aktivitas (register, login, transfer_pin, dll)
 * - description: Deskripsi detail aktivitas
 * - ip_address: Alamat IP pengguna
 * - user_agent: Informasi browser/perangkat
 * - log_type: Kategori log (user, admin, system)
 * - created_at: Waktu aktivitas
 */
class LogModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Membuat log aktivitas baru
     * 
     * Sesuai dengan DFD terbaru, log mencakup seluruh aktivitas sistem:
     * - Login/logout pengguna
     * - Pendaftaran member baru
     * - Penggunaan PIN Normal/Marketing
     * - Penarikan komisi
     * - Cron job activities
     * - Aktivitas admin (manajemen PIN, laporan)
     * 
     * Format ID log: log_[8-byte random hex] (unik dan sesuai ERD)
     * 
     * @param array $data Data log yang akan disimpan dengan format:
     *   [
     *     'id_user' => string|null,  // ID pengguna (bisa null untuk sistem)
     *     'admin_id' => string|null, // ID admin jika aktivitas oleh admin
     *     'action' => string,        // Jenis aktivitas (lihat daftar action di bawah)
     *     'description' => string,   // Deskripsi detail aktivitas
     *     'ip_address' => string,    // Alamat IP pengguna/sistem
     *     'user_agent' => string,    // Informasi browser/perangkat
     *     'log_type' => string,      // Kategori log (user/admin/system)
     *     'id_withdrawal' => string|null // ID transaksi penarikan jika terkait
     *   ]
     * 
     * Jenis action umum:
     * - 'login', 'logout': Aktivitas autentikasi pengguna
     * - 'register_normal', 'register_marketing': Pendaftaran member baru
     * - 'transfer_normal_pin': Transfer PIN Normal antar member
     * - 'grant_marketing_pin': Pemberian PIN Marketing oleh admin
     * - 'withdrawal_request', 'withdrawal_success': Penarikan komisi
     * - 'daily_commission': Cron job pembayaran komisi harian
     * - 'pin_expiry_check': Cron job pengecekan PIN kadaluarsa
     * - 'create_member': Pembuatan member baru oleh admin
     * 
     * @return bool True jika berhasil, false jika gagal
     */
    public function create_log($data) {
        $log_data = [
            'id_log' => 'log_' . bin2hex(random_bytes(8)), // ID log unik sesuai ERD
            'id_user' => $data['id_user'] ?? null,         // ID pengguna (opsional)
            'admin_id' => $data['admin_id'] ?? null,       // ID admin jika aktivitas oleh admin
            'action' => $data['action'],                   // Jenis aktivitas
            'description' => $data['description'],         // Deskripsi detail aktivitas
            'ip_address' => $data['ip_address'] ?? $this->input->ip_address(), // Alamat IP
            'user_agent' => $data['user_agent'] ?? $this->input->user_agent(), // Browser/perangkat
            'log_type' => $data['log_type'] ?? $this->determine_log_type($data), // Kategori log
            'created_at' => date('Y-m-d H:i:s')            // Timestamp aktivitas
        ];
        
        // Tambahkan id_withdrawal jika tersedia
        if (isset($data['id_withdrawal'])) {
            $log_data['id_withdrawal'] = $data['id_withdrawal'];
        }
        
        return $this->db->insert('logs', $log_data);
    }
    
    /**
     * Menentukan jenis log berdasarkan data
     * 
     * Digunakan untuk klasifikasi otomatis jenis log:
     * - 'user': Aktivitas biasa oleh member
     * - 'admin': Aktivitas oleh admin atau aktivitas administratif
     * - 'system': Aktivitas sistem (cron job, maintenance)
     * 
     * @param array $data Data log
     * @return string Jenis log (user/admin/system)
     */
    private function determine_log_type($data) {
        $admin_actions = [
            'grant_marketing_pin', 'create_member', 'admin_fee', 
            'generate_report', 'reclaim_pins', 'admin_login'
        ];
        
        $system_actions = [
            'daily_commission', 'pin_expiry_check', 'system_maintenance',
            'backup_database', 'system_error'
        ];
        
        if (isset($data['admin_id']) || in_array($data['action'], $admin_actions)) {
            return 'admin';
        } elseif (in_array($data['action'], $system_actions)) {
            return 'system';
        }
        
        return 'user';
    }
    
    /**
     * Mendapatkan semua log aktivitas untuk user tertentu
     * 
     * Digunakan untuk:
     * - Menampilkan riwayat aktivitas pengguna di dashboard member
     * - Analisis pola penggunaan sistem oleh anggota
     * - Memantau aktivitas mencurigakan pada akun pengguna
     * 
     * Data diurutkan dari yang terbaru ke terlama
     * Hanya menampilkan log tipe 'user' dan 'system'
     * 
     * @param string $user_id ID user yang akan diambil log-nya
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array data log aktivitas user
     */
    public function get_user_logs($user_id, $limit = 10, $offset = 0) {
        $this->db->where('id_user', $user_id);
        $this->db->where_in('log_type', ['user', 'system']); // Hanya log user dan system
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get('logs');
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan semua log aktivitas dalam sistem
     * 
     * Digunakan oleh admin untuk:
     * - Memantau aktivitas keseluruhan sistem melalui dashboard admin
     * - Melakukan analisis keamanan dan kinerja sistem
     * - Mengidentifikasi pola penggunaan sistem
     * - Troubleshooting masalah sistem
     * - Membuat laporan audit dan compliance
     * 
     * Data diurutkan dari yang terbaru ke terlama
     * 
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @param string|null $log_type Filter berdasarkan jenis log (user/admin/system)
     * @param string|null $start_date Filter tanggal mulai (YYYY-MM-DD)
     * @param string|null $end_date Filter tanggal akhir (YYYY-MM-DD)
     * @return array Array semua data log aktivitas
     */
    public function get_all_logs($limit = 10, $offset = 0, $log_type = null, $start_date = null, $end_date = null) {
        // Filter berdasarkan jenis log jika disediakan
        if ($log_type) {
            $this->db->where('log_type', $log_type);
        }
        
        // Filter berdasarkan rentang tanggal jika disediakan
        if ($start_date) {
            $this->db->where('created_at >=', $start_date . ' 00:00:00');
        }
        
        if ($end_date) {
            $this->db->where('created_at <=', $end_date . ' 23:59:59');
        }
        
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get('logs');
        
        return $query->result_array();
    }
    
    /**
     * Menghitung total log dalam sistem
     * 
     * Digunakan untuk pagination pada halaman laporan admin
     * Mendukung filter berdasarkan jenis log dan rentang tanggal
     * 
     * @param string|null $log_type Filter berdasarkan jenis log
     * @param string|null $start_date Filter tanggal mulai
     * @param string|null $end_date Filter tanggal akhir
     * @return int Jumlah total log
     */
    public function count_all_logs($log_type = null, $start_date = null, $end_date = null) {
        // Filter berdasarkan jenis log jika disediakan
        if ($log_type) {
            $this->db->where('log_type', $log_type);
        }
        
        // Filter berdasarkan rentang tanggal jika disediakan
        if ($start_date) {
            $this->db->where('created_at >=', $start_date . ' 00:00:00');
        }
        
        if ($end_date) {
            $this->db->where('created_at <=', $end_date . ' 23:59:59');
        }
        
        return $this->db->count_all_results('logs');
    }
    
    /**
     * Mendapatkan log aktivitas harian untuk analisis
     * 
     * Digunakan untuk:
     * - Analisis pola aktivitas harian
     * - Laporan harian untuk admin
     * - Identifikasi aktivitas mencurigakan
     * - Monitoring kinerja sistem
     * 
     * @param string $date Tanggal untuk analisis (YYYY-MM-DD)
     * @return array Array log aktivitas harian dengan analisis
     */
    public function get_daily_logs($date) {
        $start_date = $date . ' 00:00:00';
        $end_date = $date . ' 23:59:59';
        
        $this->db->where('created_at >=', $start_date);
        $this->db->where('created_at <=', $end_date);
        $this->db->order_by('created_at', 'ASC');
        $query = $this->db->get('logs');
        
        $logs = $query->result_array();
        
        // Hitung statistik harian
        $stats = [
            'total_logs' => count($logs),
            'by_type' => [
                'user' => 0,
                'admin' => 0,
                'system' => 0
            ],
            'by_action' => [],
            'peak_hour' => 0,
            'peak_count' => 0
        ];
        
        // Inisialisasi array jam
        $hourly = array_fill(0, 24, 0);
        
        foreach ($logs as $log) {
            // Hitung berdasarkan jenis log
            $log_type = $log['log_type'] ?? 'user';
            if (isset($stats['by_type'][$log_type])) {
                $stats['by_type'][$log_type]++;
            }
            
            // Hitung berdasarkan action
            $action = $log['action'];
            if (!isset($stats['by_action'][$action])) {
                $stats['by_action'][$action] = 0;
            }
            $stats['by_action'][$action]++;
            
            // Hitung aktivitas per jam
            $hour = (int)date('H', strtotime($log['created_at']));
            if ($hour >= 0 && $hour < 24) {
                $hourly[$hour]++;
            }
        }
        
        // Temukan jam puncak
        $max_hour = array_search(max($hourly), $hourly);
        $stats['peak_hour'] = $max_hour;
        $stats['peak_count'] = $hourly[$max_hour];
        
        return [
            'logs' => $logs,
            'stats' => $stats
        ];
    }
    
    /**
     * Mendapatkan log login/logout untuk keamanan
     * 
     * Digunakan untuk:
     * - Monitoring aktivitas login mencurigakan
     * - Analisis pola penggunaan sistem
     * - Fitur keamanan two-factor authentication
     * - Deteksi login dari lokasi tidak biasa
     * 
     * @param string $user_id ID user yang akan dipantau
     * @param int $limit Jumlah data per halaman
     * @return array Array log login/logout
     */
    public function get_security_logs($user_id, $limit = 20) {
        $this->db->where('id_user', $user_id);
        $this->db->where_in('action', ['login', 'logout', 'failed_login']);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('logs');
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan log transaksi sistem untuk audit
     * 
     * Digunakan untuk:
     * - Audit keuangan sistem
     * - Verifikasi transaksi PIN
     * - Pemantauan alur dana (admin fee, komisi)
     * - Laporan compliance
     * 
     * @param string|null $start_date Tanggal mulai filter
     * @param string|null $end_date Tanggal akhir filter
     * @param int $limit Jumlah data per halaman
     * @return array Array log transaksi sistem
     */
    public function get_transaction_logs($start_date = null, $end_date = null, $limit = 50) {
        $actions = [
            'register_normal', 'register_marketing', 'admin_fee',
            'withdrawal_request', 'withdrawal_success', 'daily_commission'
        ];
        
        $this->db->where_in('action', $actions);
        
        // Filter berdasarkan rentang tanggal jika disediakan
        if ($start_date) {
            $this->db->where('created_at >=', $start_date . ' 00:00:00');
        }
        
        if ($end_date) {
            $this->db->where('created_at <=', $end_date . ' 23:59:59');
        }
        
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('logs');
        
        return $query->result_array();
    }
}
