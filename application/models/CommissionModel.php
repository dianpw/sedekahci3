<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class CommissionModel
 * 
 * Model untuk mengelola sistem komisi dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola komisi harian untuk 4 level jaringan berdasarkan PIN Normal
 * - Level 1-3: Rp 25.000 per member yang mendaftar dengan PIN Normal
 * - Level 4: Rp 10.000 per member yang mendaftar dengan PIN Normal
 * - PIN Marketing tidak menghasilkan komisi untuk siapa pun
 * - Admin fee Rp 15.000 per pendaftaran dengan PIN Normal
 * - Penarikan komisi minimal Rp 50.000
 * - Pembayaran komisi dilakukan setiap hari secara otomatis
 * 
 * Struktur potensial penghasilan harian:
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * -------------------------------------------
 * Total Komisi Harian: Rp 455.000
 */
class CommissionModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('UserModel');
        $this->load->model('TransactionModel');
        $this->load->model('NetworkModel');
    }
    
    /**
     * Memproses komisi untuk pendaftaran member baru dengan PIN Normal
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Hanya pendaftaran dengan PIN Normal yang menghasilkan komisi
     * - Level 1-3: Rp 25.000 per member
     * - Level 4: Rp 10.000 per member
     * - PIN Marketing tidak menghasilkan komisi untuk siapa pun
     * - Komisi ditambahkan ke total komisi yang diperoleh
     * - Komisi akan dibayarkan melalui akun Dana setiap hari
     * 
     * @param string $transaction_id ID transaksi pendaftaran
     * @param string $new_member_id ID member baru yang mendaftar
     * @param array $network_path Array jalur jaringan [level => id_user]
     * @return bool True jika berhasil, false jika gagal
     */
    public function process_registration_commission($transaction_id, $new_member_id, $network_path) {
        // Mulai transaksi database untuk konsistensi data
        $this->db->trans_start();
        
        try {
            // Hitung dan simpan komisi untuk setiap level
            foreach ($network_path as $level => $user_id) {
                // Level 4 mendapat Rp 10.000, level lainnya Rp 25.000
                $amount = ($level < 4) ? 25000 : 10000;
                
                $this->db->insert('commissions', [
                    'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                    'id_transaction' => $transaction_id,
                    'id_user' => $user_id,
                    'level' => $level,
                    'amount' => $amount,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            // Simpan transaksi admin fee (Rp 15.000) untuk pendaftaran PIN Normal
            $admin_id = $this->get_admin_id();
            if ($admin_id) {
                $this->db->insert('transactions', [
                    'id_transaction' => 'trx_' . bin2hex(random_bytes(8)),
                    'id_user' => $admin_id,
                    'amount' => 15000,
                    'transaction_type' => 'admin_fee',
                    'status' => 'success',
                    'description' => 'Admin fee untuk pendaftaran dengan PIN Normal',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal memproses komisi pendaftaran');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error proses komisi: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mendapatkan ID admin sistem
     * 
     * Digunakan untuk:
     * - Mencatat transaksi biaya admin
     * - Mengirim komisi admin fee
     * - Mengelola sistem secara keseluruhan
     * 
     * Hanya mengambil admin pertama yang ditemukan (biasanya hanya ada 1 admin)
     * 
     * @return string|null ID admin jika ditemukan, null jika tidak
     */
    private function get_admin_id() {
        $this->db->select('id_user');
        $this->db->from('users');
        $this->db->where('role', 'admin');
        $this->db->limit(1);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row()->id_user;
        }
        
        return null;
    }
    
    /**
     * Mendapatkan komisi yang belum dibayarkan untuk user
     * 
     * Digunakan untuk:
     * - Menampilkan komisi yang akan dibayarkan di dashboard
     * - Menghitung saldo yang siap ditarik
     * - Menampilkan detail transaksi komisi pending
     * 
     * Hanya menampilkan komisi dengan status 'pending' dan hanya dari PIN Normal
     * 
     * @param string $user_id ID user yang akan dicari komisinya
     * @return array Array data komisi pending dengan detail lengkap
     */
    public function get_pending_commissions($user_id) {
        $this->db->select('c.*, t.transaction_type, t.created_at as transaction_date, u.username, u.full_name');
        $this->db->from('commissions c');
        $this->db->join('transactions t', 'c.id_transaction = t.id_transaction');
        $this->db->join('users u', 't.id_user = u.id_user');
        $this->db->where('c.id_user', $user_id);
        $this->db->where('c.status', 'pending');
        $this->db->order_by('t.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan total komisi yang belum dibayarkan
     * 
     * Digunakan untuk:
     * - Menampilkan saldo komisi di dashboard
     * - Memeriksa apakah bisa melakukan penarikan
     * - Syarat penarikan: minimal Rp 50.000
     * - Hanya menghitung komisi dari PIN Normal
     * 
     * @param string $user_id ID user yang akan dihitung komisinya
     * @return float Total komisi pending dalam bentuk angka
     */
    public function get_pending_balance($user_id) {
        $this->db->select('SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('id_user', $user_id);
        $this->db->where('status', 'pending');
        $query = $this->db->get();
        
        $result = $query->row_array();
        return $result['total'] ?: 0;
    }
    
    /**
     * Memproses penarikan komisi ke akun Dana
     * 
     * Dalam Program Sedekah:
     * - Minimal penarikan Rp 50.000
     * - Hanya komisi dari PIN Normal yang bisa ditarik
     * - Semua komisi pending akan ditarik sekaligus dalam satu transaksi
     * - Komisi yang ditarik akan berubah status menjadi 'paid'
     * - Transaksi penarikan akan dicatat dalam sistem
     * 
     * @param string $user_id ID user yang akan menarik komisi
     * @param float $amount Jumlah yang ditarik (harus sama dengan saldo pending)
     * @return bool|array True jika berhasil, array error jika gagal
     */
    public function process_withdrawal($user_id, $amount) {
        $pending_balance = $this->get_pending_balance($user_id);
        
        // Validasi jumlah penarikan
        if ($amount > $pending_balance) {
            return ['success' => false, 'message' => 'Jumlah penarikan melebihi saldo komisi'];
        }
        
        if ($amount < 50000) {
            return ['success' => false, 'message' => 'Saldo tidak mencukupi. Minimal penarikan Rp 50.000'];
        }
        
        // Mulai transaksi database
        $this->db->trans_start();
        
        try {
            // Buat transaksi penarikan
            $transaction_id = 'trx_' . bin2hex(random_bytes(8));
            $this->db->insert('transactions', [
                'id_transaction' => $transaction_id,
                'id_user' => $user_id,
                'amount' => $amount,
                'transaction_type' => 'withdrawal',
                'status' => 'pending',
                'description' => 'Permintaan penarikan komisi harian',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Ambil ID transaksi yang baru dibuat
            $new_transaction_id = $this->db->insert_id();
            
            // Update status komisi menjadi 'paid' untuk komisi yang ditarik
            $this->db->set('status', 'paid');
            $this->db->set('paid_date', date('Y-m-d H:i:s'));
            $this->db->set('id_withdrawal', $new_transaction_id);
            $this->db->where('id_user', $user_id);
            $this->db->where('status', 'pending');
            $this->db->limit(floor($amount / 25000)); // Ambil komisi per 25000 sampai total amount
            $this->db->update('commissions');
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaksi database gagal');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error penarikan komisi: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }
    
    /**
     * Memproses pembayaran komisi harian otomatis
     * 
     * Dijalankan oleh cron job setiap hari untuk:
     * - Mencari user dengan komisi pending >= Rp 50.000
     * - Memproses penarikan otomatis untuk user tersebut
     * - Mengirim komisi ke akun Dana user
     * - Mengkonfirmasi pembayaran komisi
     * 
     * Proses ini terjadi setiap hari sekitar pukul 00:00 WIB
     * 
     * @return int Jumlah penarikan yang berhasil diproses
     */
    public function process_daily_commissions() {
        // Mendapatkan daftar user dengan saldo komisi >= 50000
        $this->db->select('id_user, SUM(amount) as total_pending');
        $this->db->from('commissions');
        $this->db->where('status', 'pending');
        $this->db->group_by('id_user');
        $this->db->having('total_pending >=', 50000);
        $query = $this->db->get();
        
        $processed = 0;
        
        foreach ($query->result_array() as $row) {
            $user_id = $row['id_user'];
            $total_pending = $row['total_pending'];
            
            // Proses penarikan komisi untuk user ini
            $withdrawal_result = $this->process_withdrawal($user_id, $total_pending);
            
            if ($withdrawal_result === true) {
                // Update status transaksi menjadi 'success'
                $this->db->where('id_user', $user_id);
                $this->db->where('transaction_type', 'withdrawal');
                $this->db->where('status', 'pending');
                $this->db->limit(1);
                $this->db->update('transactions', [
                    'status' => 'success',
                    'processed_at' => date('Y-m-d H:i:s')
                ]);
                
                $processed++;
            }
        }
        
        return $processed;
    }

    /**
     * Mendapatkan riwayat komisi untuk user dengan pagination
     * 
     * Digunakan untuk halaman riwayat komisi di dashboard
     * Menampilkan data yang lebih lengkap dengan informasi member
     * 
     * @param string $user_id ID user yang akan dicari riwayat komisinya
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array riwayat komisi user dengan detail lengkap
     */
    public function get_commissions($user_id, $limit = 10, $offset = 0) {
        $this->db->select('c.*, t.id_transaction, t.amount as transaction_amount, t.created_at as transaction_date, u.username, u.full_name');
        $this->db->from('commissions c');
        $this->db->join('transactions t', 'c.id_transaction = t.id_transaction');
        $this->db->join('users u', 'c.id_user = u.id_user');
        $this->db->where('c.id_user', $user_id);
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * Menghitung total komisi untuk pagination
     * 
     * Digunakan untuk menghitung total halaman pada riwayat komisi
     * Hanya menghitung komisi untuk user tertentu
     * 
     * @param string $user_id ID user yang akan dihitung total komisinya
     * @return int Jumlah total komisi
     */
    public function count_commissions($user_id) {
        $this->db->where('id_user', $user_id);
        return $this->db->count_all_results('commissions');
    }
    
    /**
     * Mendapatkan statistik komisi harian untuk dashboard
     * 
     * Digunakan untuk menampilkan ringkasan komisi di dashboard:
     * - Total komisi yang diperoleh hari ini
     * - Total komisi yang sudah ditarik
     * - Jumlah komisi pending hari ini
     * - Komisi per level (Level 1-4)
     * 
     * @param string $user_id ID user yang akan dihitung statistiknya
     * @return array Array statistik komisi harian
     */
    public function get_daily_commission_stats($user_id) {
        // Komisi hari ini
        $today_start = date('Y-m-d 00:00:00');
        $today_end = date('Y-m-d 23:59:59');
        
        $this->db->select('level, COUNT(*) as count, SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('id_user', $user_id);
        $this->db->where('created_at >=', $today_start);
        $this->db->where('created_at <=', $today_end);
        $this->db->group_by('level');
        $query = $this->db->get();
        
        $daily_stats = [
            'level1' => 0,
            'level2' => 0,
            'level3' => 0,
            'level4' => 0,
            'total_today' => 0
        ];
        
        foreach ($query->result_array() as $row) {
            if ($row['level'] == 1) $daily_stats['level1'] = $row['total'];
            elseif ($row['level'] == 2) $daily_stats['level2'] = $row['total'];
            elseif ($row['level'] == 3) $daily_stats['level3'] = $row['total'];
            elseif ($row['level'] == 4) $daily_stats['level4'] = $row['total'];
            
            $daily_stats['total_today'] += $row['total'];
        }
        
        return $daily_stats;
    }
    
    /**
     * Menandai komisi sebagai sudah dibayarkan
     * 
     * Digunakan setelah komisi berhasil dikirim ke akun Dana:
     * - Update status komisi menjadi 'paid'
     * - Catat tanggal pembayaran
     * - Catat ID transaksi penarikan
     * 
     * @param string $user_id ID user yang komisinya dibayar
     * @param string $withdrawal_id ID transaksi penarikan
     * @return bool True jika berhasil, false jika gagal
     */
    public function mark_commissions_as_paid($user_id, $withdrawal_id) {
        $this->db->trans_start();
        
        try {
            $this->db->set('status', 'paid');
            $this->db->set('paid_date', date('Y-m-d H:i:s'));
            $this->db->set('id_withdrawal', $withdrawal_id);
            $this->db->where('id_user', $user_id);
            $this->db->where('status', 'pending');
            $this->db->update('commissions');
            
            $this->db->trans_complete();
            
            return $this->db->trans_status();
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error mark commissions as paid: ' . $e->getMessage());
            return false;
        }
    }
}
