<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class NormalPinModel
 * 
 * Model untuk mengelola PIN Normal dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - PIN Normal digunakan untuk pendaftaran member baru
 * - Menghasilkan komisi harian untuk sponsor dan upline (Level 1-4)
 * - Level 1-3: Rp 25.000 per member
 * - Level 4: Rp 10.000 per member
 * - Total potensial penghasilan: Rp 455.000 per hari
 */
class NormalPinModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Hitung jumlah PIN Normal milik user
     * 
     * @param string $user_id ID user
     * @return int
     */
    public function count_user_pins($user_id) {
        $user = $this->db->get_where('users', ['id_user' => $user_id])->row_array();
        return $user ? $user['points'] : 0;
    }
    
    /**
     * Gunakan PIN Normal untuk pendaftaran
     * 
     * @param string $user_id ID user
     * @param int $quantity Jumlah PIN yang digunakan
     * @return bool
     */
    public function use_pin($user_id, $quantity = 1) {
        $user = $this->db->get_where('users', ['id_user' => $user_id])->row_array();
        
        if (!$user || $user['points'] < $quantity) {
            return false;
        }
        
        $this->db->trans_start();
        
        $this->db->set('points', 'points - ' . $quantity, FALSE);
        $this->db->where('id_user', $user_id);
        $this->db->update('users');
        
        $this->db->trans_complete();
        
        return $this->db->trans_status() !== FALSE;
    }
    
    /**
     * Tambah PIN Normal ke user
     * 
     * @param string $user_id ID user
     * @param int $quantity Jumlah PIN yang ditambahkan
     * @return bool
     */
    public function add_pin($user_id, $quantity = 1) {
        $this->db->trans_start();
        
        $this->db->set('points', 'points + ' . $quantity, FALSE);
        $this->db->where('id_user', $user_id);
        $this->db->update('users');
        
        $this->db->trans_complete();
        
        return $this->db->trans_status() !== FALSE;
    }
    
    /**
     * Dapatkan semua transaksi terkait PIN Normal untuk user
     * 
     * @param string $user_id ID user
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_user_transactions($user_id, $limit = 10, $offset = 0) {
        $this->db->select('pt.*, u.username as target_username');
        $this->db->from('point_transactions pt');
        $this->db->join('users u', 'pt.target_user_id = u.id_user', 'left');
        $this->db->where('pt.user_id', $user_id);
        $this->db->where('pt.points >', 0); // Hanya transaksi PIN Normal
        $this->db->where('pt.deleted_at IS NULL');
        $this->db->order_by('pt.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Hitung total transaksi PIN Normal untuk user
     * 
     * @param string $user_id ID user
     * @return int
     */
    public function count_user_transactions($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('points >', 0); // Hanya transaksi PIN Normal
        $this->db->where('deleted_at IS NULL');
        return $this->db->count_all_results('point_transactions');
    }
    
    /**
     * Transfer PIN Normal ke user lain
     * 
     * @param string $from_user_id ID pengirim
     * @param string $to_user_id ID penerima
     * @param int $quantity Jumlah PIN yang ditransfer
     * @return bool
     */
    public function transfer_pins($from_user_id, $to_user_id, $quantity) {
        $from_user = $this->db->get_where('users', ['id_user' => $from_user_id])->row_array();
        
        if (!$from_user || $from_user['points'] < $quantity) {
            return false;
        }
        
        $this->db->trans_start();
        
        // Kurangi PIN dari pengirim
        $this->db->set('points', 'points - ' . $quantity, FALSE);
        $this->db->where('id_user', $from_user_id);
        $this->db->update('users');
        
        // Tambah PIN ke penerima
        $this->db->set('points', 'points + ' . $quantity, FALSE);
        $this->db->where('id_user', $to_user_id);
        $this->db->update('users');
        
        // Simpan riwayat transfer
        $this->db->insert('point_transactions', [
            'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
            'user_id' => $from_user_id,
            'target_user_id' => $to_user_id,
            'transaction_type' => 'transfer_out',
            'points' => $quantity,
            'description' => 'Transfer ' . $quantity . ' PIN Normal ke ' . $this->get_username_by_id($to_user_id),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->db->insert('point_transactions', [
            'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
            'user_id' => $to_user_id,
            'target_user_id' => $from_user_id,
            'transaction_type' => 'transfer_in',
            'points' => $quantity,
            'description' => 'Transfer ' . $quantity . ' PIN Normal dari ' . $this->get_username_by_id($from_user_id),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->db->trans_complete();
        
        return $this->db->trans_status() !== FALSE;
    }
    
    /**
     * Dapatkan username berdasarkan ID
     * 
     * @param string $user_id ID user
     * @return string
     */
    private function get_username_by_id($user_id) {
        $user = $this->db->get_where('users', ['id_user' => $user_id])->row_array();
        return $user ? $user['username'] : 'Unknown';
    }
}
