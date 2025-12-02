<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class PointModel
 * 
 * Model untuk mengelola sistem poin dalam Program Sedekah.
 * 
 * Catatan: Konsep "poin" telah diubah menjadi "PIN" sesuai ERD dan DFD terbaru.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola dua jenis PIN: PIN Normal dan PIN Marketing
 * - PIN Normal: Menghasilkan komisi harian untuk upline (Level 1-4)
 *   * Level 1-3: Rp 25.000 per member
 *   * Level 4: Rp 10.000 per member
 * - PIN Marketing: Tidak menghasilkan komisi, digunakan untuk marketing
 * - Admin fee Rp 15.000 per pendaftaran dengan PIN Normal
 * 
 * Struktur komisi harian dalam Program Sedekah:
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * -------------------------------------------
 * Total Komisi Harian: Rp 455.000
 */
class PointModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Mendapatkan status poin pengguna
     * 
     * Sesuai DFD terbaru, status poin sekarang mengacu pada:
     * - Admin memiliki saldo poin unlimited (999999) untuk keperluan operasional
     * - Poin kosong (sekarang PIN Marketing) memiliki masa berlaku yang harus dicek
     * - Jika poin kosong sudah expired, akan direset otomatis
     * 
     * Namun sesuai ERD dan DFD terbaru, konsep ini telah diganti menjadi:
     * - Jumlah PIN Normal yang dimiliki
     * - Jumlah PIN Marketing yang dimiliki
     * - Status masa berlaku PIN Marketing
     * 
     * @param string $id_user ID pengguna
     * @return array Data status poin pengguna
     */
    public function get_points_status($id_user) {
        $user = $this->db->get_where('users', ['id_user' => $id_user])->row_array();
        
        // Jika user adalah admin, kembalikan saldo poin unlimited
        if ($user && $user['role'] == 'admin') {
            return [
                'points' => 999999,
                'empty_points' => 999999,
                'empty_points_expiry' => null,
                'total_points' => 999999
            ];
        }
        
        // Cek jika poin kosong sudah expired
        if ($user['empty_points_expiry'] && strtotime($user['empty_points_expiry']) < time()) {
            // Reset poin kosong yang expired
            $this->db->set('empty_points', 0);
            $this->db->set('empty_points_expiry', NULL);
            $this->db->where('id_user', $id_user);
            $this->db->update('users');
            
            $user['empty_points'] = 0;
            $user['empty_points_expiry'] = NULL;
        }
        
        return [
            'points' => $user['points'],
            'empty_points' => $user['empty_points'],
            'empty_points_expiry' => $user['empty_points_expiry'],
            'total_points' => $user['points'] + $user['empty_points']
        ];
    }
    
    /**
     * Transfer poin antar pengguna
     * 
     * Sesuai DFD dan ERD terbaru:
     * - Transfer PIN Normal antar member
     * - Admin memiliki saldo PIN unlimited
     * - Transfer PIN Normal akan memicu proses komisi normal
     * - Transfer PIN Marketing tidak memicu komisi
     * 
     * Namun dalam implementasi terbaru, transfer poin diimplementasikan
     * melalui NormalPinModel dan MarketingPinModel terpisah.
     * 
     * @param string $from_user_id ID pengirim
     * @param string $to_user_id ID penerima
     * @param int $points Jumlah poin reguler
     * @param int $empty_points Jumlah poin kosong
     * @return bool True jika berhasil, false jika gagal
     */
    public function transfer_points($from_user_id, $to_user_id, $points, $empty_points = 0) {
        $this->db->trans_start();
        
        // Untuk admin, tidak perlu mengurangi poin
        $from_user = $this->db->get_where('users', ['id_user' => $from_user_id])->row_array();
        $is_admin = $from_user && $from_user['role'] == 'admin';
        
        if (!$is_admin) {
            // Pastikan tidak mentransfer lebih dari yang dimiliki
            $total_available = $from_user['points'] + $from_user['empty_points'];
            if (($points + $empty_points) > $total_available) {
                $this->db->trans_complete();
                return false;
            }
            
            // Kurangi poin dari pengirim
            $this->db->set('points', 'points - ' . $points, false);
            $this->db->set('empty_points', 'empty_points - ' . $empty_points, false);
            $this->db->where('id_user', $from_user_id);
            $this->db->update('users');
        }
        
        // Tambah poin ke penerima
        $this->db->set('points', 'points + ' . $points, false);
        $this->db->set('empty_points', 'empty_points + ' . $empty_points, false);
        $this->db->where('id_user', $to_user_id);
        $this->db->update('users');
        
        // Simpan riwayat transaksi
        $this->db->insert('point_transactions', [
            'user_id' => $from_user_id,
            'transaction_type' => 'transfer_out',
            'points' => $points,
            'empty_points' => $empty_points,
            'target_user_id' => $to_user_id,
            'description' => 'Transfer poin ke ' . $this->get_username_by_id($to_user_id),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->db->insert('point_transactions', [
            'user_id' => $to_user_id,
            'transaction_type' => 'transfer_in',
            'points' => $points,
            'empty_points' => $empty_points,
            'target_user_id' => $from_user_id,
            'description' => 'Transfer poin dari ' . $this->get_username_by_id($from_user_id),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }
    
    /**
     * Redeem poin untuk pendaftaran anggota baru
     * 
     * Sesuai ERD dan DFD terbaru:
     * - Menggunakan PIN Normal untuk pendaftaran yang menghasilkan komisi
     * - Menggunakan PIN Marketing untuk pendaftaran tanpa komisi
     * - Setiap pendaftaran membutuhkan 1 PIN
     * 
     * Dalam implementasi:
     * - Hanya mengurangi saldo poin sesuai jenis yang dipilih
     * - Proses pendaftaran dan komisi dihandle oleh controller
     * 
     * @param string $id_user ID pengguna yang melakukan redeem
     * @param bool $use_empty_points Gunakan poin kosong jika true
     * @return bool True jika berhasil, false jika gagal
     */
    public function redeem_points($id_user, $use_empty_points = false) {
        $this->db->trans_start();
        
        if ($use_empty_points) {
            // Gunakan poin kosong (PIN Marketing)
            $this->db->set('empty_points', 'empty_points - 1', false);
            $this->db->where('id_user', $id_user);
            $this->db->update('users');
            
            // Simpan riwayat transaksi poin kosong
            $this->db->insert('point_transactions', [
                'id_user' => $id_user,
                'transaction_type' => 'redeem_empty',
                'points' => 0,
                'empty_points' => 1,
                'description' => 'Redeem poin kosong untuk pendaftaran member baru',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            // Gunakan poin reguler (PIN Normal)
            $this->db->set('points', 'points - 1', false);
            $this->db->where('id_user', $id_user);
            $this->db->update('users');
            
            // Simpan riwayat transaksi poin reguler
            $this->db->insert('point_transactions', [
                'id_user' => $id_user,
                'transaction_type' => 'redeem',
                'points' => 1,
                'empty_points' => 0,
                'description' => 'Redeem poin reguler untuk pendaftaran member baru',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }
    
    /**
     * Memberikan poin kosong kepada pengguna
     * 
     * Sesuai DFD terbaru, fungsi ini dilakukan oleh admin untuk:
     * - Mengeluarkan PIN Marketing dengan batas waktu tertentu
     * - Memberikan PIN Marketing ke member tertentu
     * - Menentukan masa berlaku PIN Marketing
     * 
     * Dalam implementasi:
     * - Diganti dengan MarketingPinModel::grant_pins()
     * - Menggunakan transaction untuk konsistensi data
     * 
     * @param string $id_user ID pengguna yang akan diberi poin
     * @param int $empty_points Jumlah poin kosong
     * @param string $expiry_date Tanggal kadaluarsa poin kosong
     * @return bool True jika berhasil, false jika gagal
     */
    public function grant_empty_points($id_user, $empty_points, $expiry_date) {
        $this->db->trans_start();
        
        // Tambah poin kosong
        $this->db->set('empty_points', 'empty_points + ' . $empty_points, false);
        $this->db->set('empty_points_expiry', $expiry_date);
        $this->db->where('id_user', $id_user);
        $this->db->update('users');
        
        // Simpan riwayat transaksi
        $this->db->insert('point_transactions', [
            'id_user' => $id_user,
            'transaction_type' => 'admin_grant',
            'points' => 0,
            'empty_points' => $empty_points,
            'description' => 'Pemberian poin kosong oleh admin',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }
    
    /**
     * Cek dan reset poin kosong yang sudah expired
     * 
     * Sesuai ERD dan DFD terbaru:
     * - PIN Marketing memiliki masa berlaku terbatas
     * - PIN Marketing yang expired akan dinonaktifkan
     * - Proses ini dijalankan oleh cron job harian
     * 
     * Dalam implementasi:
     * - Diganti dengan MarketingPinModel::deactivate_expired_pins()
     * - Menggunakan transaction untuk konsistensi data
     * 
     * @return int Jumlah pengguna yang poin kosongnya direset
     */
    public function check_and_reset_expired_empty_points() {
        $this->db->set('empty_points', 0);
        $this->db->set('empty_points_expiry', NULL);
        $this->db->where('empty_points_expiry <', date('Y-m-d H:i:s'));
        $this->db->where('empty_points >', 0);
        $this->db->update('users');
        
        return $this->db->affected_rows();
    }
    
    /**
     * Dapatkan riwayat transaksi poin pengguna
     * 
     * Sesuai DFD terbaru:
     * - Riwayat transaksi PIN (Normal dan Marketing)
     * - Termasuk transfer, redeem, dan pemberian oleh admin
     * - Untuk analisis penggunaan PIN dalam sistem
     * 
     * Dalam implementasi:
     * - Digabungkan dari transaksi normal_pins dan marketing_pins
     * - Diurutkan berdasarkan tanggal terbaru
     * 
     * @param string $id_user ID pengguna
     * @param int $limit Jumlah data per halaman
     * @param int $offset Posisi data awal
     * @return array Array riwayat transaksi poin
     */
    public function get_point_transactions($id_user, $limit = 10, $offset = 0) {
        $this->db->where('id_user', $id_user);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get('point_transactions')->result_array();
    }
    
    /**
     * Dapatkan username berdasarkan ID
     * 
     * Fungsi helper untuk mendapatkan username dari ID pengguna
     * Digunakan untuk menampilkan username dalam deskripsi transaksi
     * 
     * @param string $id_user ID pengguna
     * @return string Username pengguna atau 'Unknown' jika tidak ditemukan
     */
    private function get_username_by_id($id_user) {
        $user = $this->db->get_where('users', ['id_user' => $id_user])->row_array();
        return $user ? $user['username'] : 'Unknown';
    }

    /**
     * Hitung total transaksi poin pengguna
     * 
     * Digunakan untuk pagination riwayat transaksi poin
     * 
     * @param string $user_id ID pengguna
     * @return int Jumlah total transaksi poin
     */
    public function count_point_transactions($user_id) {
        $this->db->where('id_user', $user_id);
        return $this->db->count_all_results('point_transactions');
    }
}
