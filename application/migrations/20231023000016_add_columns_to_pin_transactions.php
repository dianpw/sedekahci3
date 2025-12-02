<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_columns_to_pin_transactions extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        // Cek apakah tabel pin_transactions ada
        if (!$this->db->table_exists('pin_transactions')) {
            $this->db->trans_rollback();
            show_error('Tabel pin_transactions tidak ditemukan');
        }
        
        // Cek apakah kolom sudah ada
        $fields = $this->db->field_data('pin_transactions');
        $field_names = array_column($fields, 'name');
        
        $new_fields = [];
        
        if (!in_array('points_added', $field_names)) {
            $new_fields['points_added'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!in_array('points_removed', $field_names)) {
            $new_fields['points_removed'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!in_array('empty_points_added', $field_names)) {
            $new_fields['empty_points_added'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!in_array('empty_points_removed', $field_names)) {
            $new_fields['empty_points_removed'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!empty($new_fields)) {
            $this->dbforge->add_column('pin_transactions', $new_fields);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            show_error('Gagal menambahkan kolom ke tabel pin_transactions: ' . $error['message']);
        }
    }

    public function down() {
        $this->db->trans_start();
        
        // Hapus kolom jika ada
        $fields = $this->db->field_data('pin_transactions');
        $field_names = array_column($fields, 'name');
        
        if (in_array('points_added', $field_names)) {
            $this->dbforge->drop_column('pin_transactions', 'points_added');
        }
        
        if (in_array('points_removed', $field_names)) {
            $this->dbforge->drop_column('pin_transactions', 'points_removed');
        }
        
        if (in_array('empty_points_added', $field_names)) {
            $this->dbforge->drop_column('pin_transactions', 'empty_points_added');
        }
        
        if (in_array('empty_points_removed', $field_names)) {
            $this->dbforge->drop_column('pin_transactions', 'empty_points_removed');
        }
        
        $this->db->trans_complete();
    }
}
