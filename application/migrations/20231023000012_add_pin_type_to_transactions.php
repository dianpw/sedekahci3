<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_pin_type_to_transactions extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        // Cek apakah tabel transactions sudah ada
        if (!$this->db->table_exists('transactions')) {
            $this->db->trans_rollback();
            show_error('Tabel transactions tidak ditemukan');
        }
        
        // Cek apakah kolom pin_type sudah ada sebelum menambahkan
        $fields = $this->db->field_data('transactions');
        $field_names = array_column($fields, 'name');
        
        if (!in_array('pin_type', $field_names)) {
            $fields = array(
                'pin_type' => array(
                    'type' => 'ENUM',
                    'constraint' => array('normal', 'marketing'),
                    'null' => true
                )
            );
            
            $this->dbforge->add_column('transactions', $fields);
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        $this->db->trans_start();
        
        // Hapus kolom jika ada
        $fields = $this->db->field_data('transactions');
        $field_names = array_column($fields, 'name');
        
        if (in_array('pin_type', $field_names)) {
            $this->dbforge->drop_column('transactions', 'pin_type');
        }
        
        $this->db->trans_complete();
    }
}
