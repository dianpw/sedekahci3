<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_level_column_to_transactions extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        // Cek apakah tabel transactions sudah ada
        if (!$this->db->table_exists('transactions')) {
            $this->db->trans_rollback();
            show_error('Tabel transactions tidak ditemukan');
        }
        
        // Cek apakah kolom level sudah ada
        $fields = $this->db->field_data('transactions');
        $field_names = array_column($fields, 'name');
        
        if (!in_array('level', $field_names)) {
            // Tambahkan kolom level
            $fields = array(
                'level' => array(
                    'type' => 'INT',
                    'constraint' => '1',
                    'null' => true
                )
            );
            
            $this->dbforge->add_column('transactions', $fields);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            show_error('Gagal menambahkan kolom level ke tabel transactions: ' . $error['message']);
        }
    }

    public function down() {
        $this->db->trans_start();
        
        // Hapus kolom level jika ada
        $fields = $this->db->field_data('transactions');
        $field_names = array_column($fields, 'name');
        
        if (in_array('level', $field_names)) {
            $this->dbforge->drop_column('transactions', 'level');
        }
        
        $this->db->trans_complete();
    }
}
