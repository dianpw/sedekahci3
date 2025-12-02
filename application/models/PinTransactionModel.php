<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class PinTransactionModel
 * 
 * Model untuk mengelola transaksi PIN dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola transaksi pembelian PIN Normal
 * - Mengelola transaksi transfer PIN Normal antar member
 * - Mengelola transaksi pemberian PIN Marketing oleh admin
 * - Mengelola penggunaan PIN untuk pendaftaran member baru
 */
class PinTransactionModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Dapatkan semua transaksi PIN dengan pagination
     * 
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_all_transactions($limit = 10, $offset = 0) {
        $this->db->select('pt.*, u1.username as sender, u2.username as receiver');
        $this->db->from('pin_transactions pt');
        $this->db->join('users u1', 'pt.id_user = u1.id_user', 'left');
        $this->db->join('users u2', 'pt.target_user_id = u2.id_user', 'left');
        $this->db->order_by('pt.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Dapatkan jumlah total transaksi PIN
     * 
     * @return int
     */
    public function count_all_transactions() {
        return $this->db->count_all_results('pin_transactions');
    }
    
    /**
     * Dapatkan transaksi PIN untuk user tertentu
     * 
     * @param string $user_id ID user
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_user_transactions($user_id, $limit = 10, $offset = 0) {
        $this->db->select('pt.*, u.username as target_user');
        $this->db->from('pin_transactions pt');
        $this->db->join('users u', 'pt.target_user_id = u.id_user', 'left');
        $this->db->where('pt.id_user', $user_id);
        $this->db->order_by('pt.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Dapatkan jumlah transaksi PIN user
     * 
     * @param string $user_id ID user
     * @return int
     */
    public function count_user_transactions($user_id) {
        $this->db->where('id_user', $user_id);
        return $this->db->count_all_results('pin_transactions');
    }
    
    /**
     * Buat transaksi PIN baru
     * 
     * @param array $data Data transaksi
     * @return bool
     */
    public function create_transaction($data) {
        $transaction_data = [
            'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
            'id_user' => $data['id_user'],
            'target_user_id' => $data['target_user_id'] ?? null,
            'transaction_type' => $data['transaction_type'],
            'points_added' => $data['points_added'] ?? 0,
            'points_removed' => $data['points_removed'] ?? 0,
            'description' => $data['description'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->insert('pin_transactions', $transaction_data);
    }
}
