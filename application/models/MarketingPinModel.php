<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class MarketingPinModel
 * 
 * Model untuk mengelola PIN Marketing dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - PIN Marketing dikeluarkan oleh admin untuk keperluan marketing
 * - Tidak menghasilkan komisi untuk sponsor atau upline
 * - Memiliki masa berlaku terbatas (misal 7 hari)
 * - Digunakan untuk mempercepat pertumbuhan jaringan
 */
class MarketingPinModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Memberikan PIN Marketing ke member
     * 
     * @param string $issuer_id ID admin yang mengeluarkan PIN
     * @param string $recipient_id ID member yang menerima PIN
     * @param int $quantity Jumlah PIN yang diberikan
     * @param string $expiry_date Tanggal kadaluarsa PIN
     * @return bool
     */
    public function issue_marketing_pin($issuer_id, $recipient_id, $quantity, $expiry_date) {
        $this->db->trans_start();
        
        for ($i = 0; $i < $quantity; $i++) {
            $pin_data = [
                'id_pin' => 'mkt_' . bin2hex(random_bytes(8)),
                'pin_code' => 'MKP-' . strtoupper(bin2hex(random_bytes(4))),
                'issued_by' => $issuer_id,
                'owner_id' => $recipient_id,
                'status' => 'active',
                'is_used' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'expiry_date' => $expiry_date
            ];
            
            $this->db->insert('marketing_pins', $pin_data);
        }
        
        $this->db->trans_complete();
        
        return $this->db->trans_status() !== FALSE;
    }
    
    /**
     * Menggunakan PIN Marketing untuk pendaftaran
     * 
     * @param string $pin_code Kode PIN Marketing
     * @param string $new_member_id ID member baru
     * @return bool
     */
    public function use_marketing_pin($pin_code, $new_member_id) {
        $this->db->trans_start();
        
        // Cek apakah PIN Marketing valid dan belum expired
        $pin = $this->db->get_where('marketing_pins', [
            'pin_code' => $pin_code,
            'is_used' => 0,
            'status' => 'active',
            'expiry_date >=' => date('Y-m-d H:i:s')
        ])->row_array();
        
        if (!$pin) {
            $this->db->trans_rollback();
            return false;
        }
        
        // Update status PIN menjadi digunakan
        $this->db->where('id_pin', $pin['id_pin']);
        $this->db->update('marketing_pins', [
            'is_used' => 1,
            'used_by' => $new_member_id,
            'used_at' => date('Y-m-d H:i:s'),
            'status' => 'inactive'
        ]);
        
        $this->db->trans_complete();
        
        return $this->db->trans_status() !== FALSE;
    }
    
    /**
     * Dapatkan semua PIN Marketing milik user
     * 
     * @param string $user_id ID user
     * @return array
     */
    public function get_user_marketing_pins($user_id) {
        $this->db->select('mp.*, u.username as issuer_username, up.full_name as issuer_name');
        $this->db->from('marketing_pins mp');
        $this->db->join('users u', 'mp.issued_by = u.id_user', 'left');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user', 'left');
        $this->db->where('mp.owner_id', $user_id);
        // HAPUS PENGGUNAAN deleted_at KARENA TIDAK ADA DI TABEL
        $this->db->order_by('mp.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Hitung jumlah PIN Marketing aktif milik user
     * 
     * @param string $user_id ID user
     * @return int
     */
    public function count_user_pins($user_id) {
        $this->db->where('owner_id', $user_id);
        $this->db->where('is_used', 0);
        $this->db->where('status', 'active');
        $this->db->where('expiry_date >=', date('Y-m-d H:i:s'));
        // HAPUS PENGGUNAAN deleted_at KARENA TIDAK ADA DI TABEL
        return $this->db->count_all_results('marketing_pins');
    }
    
    /**
     * Hitung jumlah PIN Marketing yang sudah expired
     * 
     * @param string $user_id ID user
     * @return int
     */
    public function count_expired_pins($user_id) {
        $this->db->where('owner_id', $user_id);
        $this->db->where('expiry_date <', date('Y-m-d H:i:s'));
        $this->db->where('is_used', 0);
        // HAPUS PENGGUNAAN deleted_at KARENA TIDAK ADA DI TABEL
        return $this->db->count_all_results('marketing_pins');
    }
    
    /**
     * Nonaktifkan PIN Marketing yang sudah expired
     * 
     * @return int Jumlah PIN yang dinonaktifkan
     */
    public function deactivate_expired_pins() {
        $this->db->set('status', 'expired');
        $this->db->set('is_used', 1);
        $this->db->where('expiry_date <', date('Y-m-d H:i:s'));
        $this->db->where('is_used', 0);
        $this->db->where('status', 'active');
        $this->db->update('marketing_pins');
        
        return $this->db->affected_rows();
    }
    
    /**
     * Dapatkan semua PIN Marketing
     * 
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_all_pins($limit = 10, $offset = 0) {
        $this->db->select('mp.*, u1.username as owner_username, u1.full_name as owner_name, 
                          u2.username as issuer_username, u2.full_name as issuer_name');
        $this->db->from('marketing_pins mp');
        $this->db->join('users u1', 'mp.owner_id = u1.id_user', 'left');
        $this->db->join('users u2', 'mp.issued_by = u2.id_user', 'left');
        // HAPUS PENGGUNAAN deleted_at KARENA TIDAK ADA DI TABEL
        $this->db->order_by('mp.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Dapatkan detail PIN Marketing berdasarkan kode
     * 
     * @param string $pin_code Kode PIN
     * @return array|bool
     */
    public function get_pin_by_code($pin_code) {
        $this->db->where('pin_code', $pin_code);
        // HAPUS PENGGUNAAN deleted_at KARENA TIDAK ADA DI TABEL
        $query = $this->db->get('marketing_pins');
        
        return $query->num_rows() > 0 ? $query->row_array() : false;
    }
    
    /**
     * Hitung total PIN Marketing
     * 
     * @return int
     */
    public function count_all_pins() {
        // HAPUS PENGGUNAAN deleted_at KARENA TIDAK ADA DI TABEL
        return $this->db->count_all_results('marketing_pins');
    }
    
    /**
     * Soft delete PIN Marketing
     * 
     * @param string $pin_id ID PIN
     * @return bool
     */
    public function delete_pin($pin_id) {
        // Karena tidak ada kolom deleted_at, kita akan benar-benar menghapus PIN
        // atau mengubah status menjadi 'deleted'
        return $this->db->update('marketing_pins', [
            'status' => 'deleted'
        ], ['id_pin' => $pin_id]);
    }
}
