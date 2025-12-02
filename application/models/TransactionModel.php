<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class TransactionModel
 * 
 * Model untuk mengelola transaksi dalam Program Sedekah.
 * 
 * Sesuai dengan ERD dan DFD terbaru, TransactionModel mengelola:
 * - Transaksi pendaftaran dengan PIN Normal dan PIN Marketing
 * - Transaksi komisi harian untuk 4 level jaringan
 * - Transaksi penarikan komisi ke akun Dana
 * - Transaksi admin fee untuk pendaftaran PIN Normal
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Setiap pendaftaran dengan PIN Normal menghasilkan:
 *   * Transaksi pendaftaran (Rp 100.000)
 *   * Transaksi admin fee (Rp 15.000 ke admin)
 *   * Transaksi komisi untuk sponsor/upline (Level 1-4)
 * - Setiap pendaftaran dengan PIN Marketing hanya menghasilkan:
 *   * Transaksi pendaftaran (tanpa biaya)
 *   * Tanpa komisi dan admin fee
 * - Penarikan komisi minimal Rp 50.000 melalui akun Dana
 */
class TransactionModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Membuat transaksi baru dalam sistem
     * 
     * Sesuai ERD dan DFD terbaru, transaksi mencakup:
     * - registration_normal: Pendaftaran member baru dengan PIN Normal
     *   * Menghasilkan transaksi admin fee (Rp 15.000)
     *   * Menghasilkan transaksi komisi untuk upline (Level 1-4)
     * - registration_marketing: Pendaftaran dengan PIN Marketing
     *   * Tidak menghasilkan komisi atau admin fee
     * - withdrawal: Penarikan komisi ke akun Dana
     *   * Minimal Rp 50.000
     *   * Diproses otomatis harian
     * - admin_fee: Transaksi khusus untuk admin fee
     * 
     * Setiap transaksi harus memiliki:
     * - ID transaksi unik dengan format trx_[8-byte hex]
     * - ID user yang terkait
     * - Jenis PIN (normal/marketing) jika pendaftaran
     * - Status transaksi (success/pending/failed)
     * - Timestamp pembuatan
     * 
     * @param array $data Data transaksi yang akan disimpan dengan format:
     *   [
     *     'id_transaction' => string,
     *     'id_user' => string,
     *     'amount' => float,
     *     'transaction_type' => string,
     *     'pin_type' => string|null, // 'normal' atau 'marketing'
     *     'status' => string,
     *     'description' => string,
     *     'id_withdrawal' => string|null // Jika terkait transaksi penarikan
     *   ]
     * @return bool True jika berhasil, false jika gagal
     */
    public function create_transaction($data) {
        $this->db->trans_start();
        
        try {
            $transaction_data = [
                'id_transaction' => $data['id_transaction'],
                'id_user' => $data['id_user'],
                'amount' => $data['amount'] ?? 0,
                'transaction_type' => $data['transaction_type'],
                'status' => $data['status'] ?? 'success',
                'description' => $data['description'],
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Tambahkan field tambahan sesuai ERD terbaru
            if (isset($data['pin_type'])) {
                $transaction_data['pin_type'] = $data['pin_type'];
            }
            
            if (isset($data['id_withdrawal'])) {
                $transaction_data['id_withdrawal'] = $data['id_withdrawal'];
            }
            
            // Admin fee untuk pendaftaran PIN Normal
            if ($data['transaction_type'] == 'registration_normal') {
                $transaction_data['admin_fee'] = 15000;
            }
            
            $this->db->insert('transactions', $transaction_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal membuat transaksi');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error create_transaction: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mendapatkan riwayat transaksi pengguna
     * 
     * Sesuai ERD dan DFD terbaru, transaksi pengguna mencakup:
     * - Transaksi pendaftaran (PIN Normal/Marketing)
     * - Transaksi penarikan komisi
     * - Transaksi admin fee (untuk admin)
     * - Transaksi komisi harian
     * 
     * Data yang ditampilkan:
     * - ID transaksi unik
     * - Username dan nama lengkap
     * - Jenis transaksi dan nominal
     * - Jenis PIN yang digunakan
     * - Status transaksi
     * - Timestamp transaksi
     * 
     * Data diurutkan dari yang terbaru ke terlama
     * Hanya menampilkan transaksi aktif (tidak dihapus)
     * 
     * @param string $user_id ID pengguna
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array riwayat transaksi pengguna
     */
    public function get_transaction_history($user_id, $limit = 10, $offset = 0) {
        $this->db->select('t.*, u.username, up.full_name, n.level');
        $this->db->from('transactions t');
        $this->db->join('users u', 't.id_user = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->join('networks n', 't.id_transaction = n.id_transaction', 'left');
        $this->db->where('t.id_user', $user_id);
        $this->db->where('t.deleted_at IS NULL');
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan statistik transaksi harian
     * 
     * Sesuai dengan sistem matahari unlimited titik, statistik harian mencakup:
     * - Total pendaftaran PIN Normal hari ini
     * - Total pendaftaran PIN Marketing hari ini
     * - Total admin fee dari PIN Normal (Rp 15.000 per transaksi)
     * - Total komisi yang dibayarkan hari ini
     * - Total komisi yang masih pending
     * 
     * Statistik ini digunakan untuk:
     * - Laporan harian admin
     * - Monitoring pertumbuhan jaringan per jenis PIN
     * - Perhitungan potensial penghasilan harian
     * 
     * @return array Array statistik transaksi harian dengan format:
     *   [
     *     'total_registrations_normal' => int,
     *     'total_registrations_marketing' => int,
     *     'total_admin_fee' => float,
     *     'total_paid_commissions' => float,
     *     'total_pending_commissions' => float
     *   ]
     */
    public function get_daily_transaction_stats() {
        $stats = [
            'total_registrations_normal' => 0,
            'total_registrations_marketing' => 0,
            'total_admin_fee' => 0,
            'total_paid_commissions' => 0,
            'total_pending_commissions' => 0
        ];
        
        $today_start = date('Y-m-d 00:00:00');
        $today_end = date('Y-m-d 23:59:59');
        
        // Pendaftaran hari ini dengan PIN Normal
        $this->db->where('transaction_type', 'registration_normal');
        $this->db->where('created_at >=', $today_start);
        $this->db->where('created_at <=', $today_end);
        $stats['total_registrations_normal'] = $this->db->count_all_results('transactions');
        
        // Pendaftaran hari ini dengan PIN Marketing
        $this->db->where('transaction_type', 'registration_marketing');
        $this->db->where('created_at >=', $today_start);
        $this->db->where('created_at <=', $today_end);
        $stats['total_registrations_marketing'] = $this->db->count_all_results('transactions');
        
        // Admin fee hari ini (Rp 15.000 per PIN Normal)
        $stats['total_admin_fee'] = $stats['total_registrations_normal'] * 15000;
        
        // Komisi yang sudah dibayarkan hari ini
        $this->db->select('SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('status', 'paid');
        $this->db->where('paid_date >=', $today_start);
        $this->db->where('paid_date <=', $today_end);
        $query = $this->db->get();
        $result = $query->row_array();
        $stats['total_paid_commissions'] = $result['total'] ?: 0;
        
        // Komisi yang masih pending
        $this->db->select('SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('status', 'pending');
        $query = $this->db->get();
        $result = $query->row_array();
        $stats['total_pending_commissions'] = $result['total'] ?: 0;
        
        return $stats;
    }
    
    /**
     * Mendapatkan laporan transaksi bulanan
     * 
     * Sesuai ERD terbaru, laporan transaksi bulanan mencakup:
     * - Transaksi pendaftaran dengan detail PIN
     * - Transaksi penarikan komisi dengan status
     * - Transaksi admin fee
     * - Transaksi komisi per level
     * 
     * Data yang ditampilkan:
     * - ID transaksi unik
     * - Username dan nama lengkap pengguna
     * - Jenis PIN yang digunakan (normal/marketing)
     * - Jenis transaksi dan jumlah nominal
     * - Status transaksi
     * - Deskripsi dan timestamp transaksi
     * - Level jaringan (untuk transaksi komisi)
     * 
     * @param int $year Tahun laporan
     * @param int $month Bulan laporan (1-12)
     * @return array Array data laporan transaksi bulanan
     */
    public function get_monthly_transaction_report($year, $month) {
        $this->db->select('t.*, u.username, up.full_name, n.level');
        $this->db->from('transactions t');
        $this->db->join('users u', 't.id_user = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->join('networks n', 't.id_transaction = n.id_transaction', 'left');
        $this->db->where('YEAR(t.created_at)', $year);
        $this->db->where('MONTH(t.created_at)', $month);
        $this->db->where('t.deleted_at IS NULL');
        $this->db->order_by('t.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * Mendapatkan semua transaksi dengan pagination
     * 
     * Digunakan oleh admin untuk memantau seluruh sistem:
     * - Semua transaksi pendaftaran (PIN Normal/Marketing)
     * - Semua transaksi penarikan komisi
     * - Semua transaksi admin fee
     * - Semua transaksi komisi harian
     * 
     * Data yang ditampilkan:
     * - Detail lengkap transaksi
     * - Informasi pengguna (username dan nama lengkap)
     * - Jenis PIN yang digunakan
     * - Diurutkan dari yang terbaru ke terlama
     * 
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array semua transaksi
     */
    public function get_all_transactions($limit = 10, $offset = 0) {
        $this->db->select('t.*, u.username, up.full_name, n.level');
        $this->db->from('transactions t');
        $this->db->join('users u', 't.id_user = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->join('networks n', 't.id_transaction = n.id_transaction', 'left');
        $this->db->where('t.deleted_at IS NULL');
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Menghitung total transaksi
     * 
     * Digunakan untuk pagination pada halaman transaksi admin
     * 
     * @return int Jumlah total transaksi aktif
     */
    public function count_all_transactions() {
        $this->db->where('deleted_at IS NULL');
        return $this->db->count_all_results('transactions');
    }
    
    /**
     * Mendapatkan riwayat penarikan komisi pengguna
     * 
     * Menampilkan semua transaksi penarikan komisi yang pernah dilakukan:
     * - Tanggal dan waktu penarikan
     * - Jumlah yang ditarik
     * - Status penarikan (pending/diproses/selesai)
     * - Waktu pemrosesan (untuk penarikan yang selesai)
     * 
     * @param string $user_id ID pengguna
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array riwayat penarikan komisi
     */
    public function get_withdraw_history($user_id, $limit = 10, $offset = 0) {
        $this->db->select('t.*, u.username, up.full_name');
        $this->db->from('transactions t');
        $this->db->join('users u', 't.id_user = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('t.id_user', $user_id);
        $this->db->where('t.transaction_type', 'withdrawal');
        $this->db->where('t.deleted_at IS NULL');
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Menghitung riwayat penarikan komisi
     * 
     * Digunakan untuk pagination pada halaman riwayat penarikan
     * 
     * @param string $user_id ID pengguna
     * @return int Jumlah total penarikan komisi
     */
    public function count_withdraw_history($user_id) {
        $this->db->where('id_user', $user_id);
        $this->db->where('transaction_type', 'withdrawal');
        $this->db->where('deleted_at IS NULL');
        return $this->db->count_all_results('transactions');
    }
    
    /**
     * Memproses penarikan komisi otomatis harian
     * 
     * Dipanggil oleh cron job untuk memproses penarikan komisi:
     * 1. Mencari user dengan komisi pending >= Rp 50.000
     * 2. Membuat transaksi penarikan
     * 3. Memperbarui status komisi menjadi 'paid'
     * 4. Mengirim komisi ke akun Dana
     * 
     * @return int Jumlah penarikan yang berhasil diproses
     */
    public function process_daily_withdrawals() {
        $this->load->model('CommissionModel');
        $processed = 0;
        
        // Dapatkan user dengan komisi pending >= 50.000
        $users = $this->CommissionModel->get_users_with_pending_commissions(50000);
        
        foreach ($users as $user) {
            $transaction_id = 'trx_' . bin2hex(random_bytes(8));
            $amount = $user['pending_balance'];
            
            // Buat transaksi penarikan
            $this->create_transaction([
                'id_transaction' => $transaction_id,
                'id_user' => $user['id_user'],
                'amount' => $amount,
                'transaction_type' => 'withdrawal',
                'status' => 'pending',
                'description' => "Penarikan komisi otomatis harian",
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Update status komisi menjadi paid
            $this->CommissionModel->mark_commissions_as_paid($user['id_user'], $amount, $transaction_id);
            
            $processed++;
        }
        
        return $processed;
    }
    
    /**
     * Mendapatkan laporan transaksi per jenis PIN
     * 
     * Digunakan untuk analisis pertumbuhan jaringan:
     * - Bandingkan pertumbuhan PIN Normal vs PIN Marketing
     * - Hitung total pendapatan admin fee
     * - Analisis efektivitas distribusi PIN
     * 
     * @param int $year Tahun laporan
     * @param int $month Bulan laporan (1-12)
     * @return array Array laporan transaksi per jenis PIN
     */
    public function get_pin_transaction_report($year, $month) {
        $this->db->select('pin_type, COUNT(*) as count, SUM(amount) as total_amount');
        $this->db->from('transactions');
        $this->db->where('YEAR(created_at)', $year);
        $this->db->where('MONTH(created_at)', $month);
        $this->db->where('pin_type IS NOT NULL');
        $this->db->where('deleted_at IS NULL');
        $this->db->group_by('pin_type');
        $query = $this->db->get();
        
        $report = [
            'normal_pins' => [
                'count' => 0,
                'total_amount' => 0,
                'admin_fee' => 0
            ],
            'marketing_pins' => [
                'count' => 0,
                'total_amount' => 0
            ]
        ];
        
        foreach ($query->result_array() as $row) {
            if ($row['pin_type'] == 'normal') {
                $report['normal_pins']['count'] = $row['count'];
                $report['normal_pins']['total_amount'] = $row['total_amount'];
                $report['normal_pins']['admin_fee'] = $row['count'] * 15000;
            } elseif ($row['pin_type'] == 'marketing') {
                $report['marketing_pins']['count'] = $row['count'];
                $report['marketing_pins']['total_amount'] = $row['total_amount'];
            }
        }
        
        return $report;
    }
}
