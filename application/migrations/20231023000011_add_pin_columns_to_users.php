<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_pin_columns_to_users extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        // Cek apakah tabel users sudah ada
        if (!$this->db->table_exists('users')) {
            $this->db->trans_rollback();
            show_error('Tabel users tidak ditemukan');
        }
        
        // Cek apakah kolom sudah ada sebelum menambahkan
        $fields = $this->db->field_data('users');
        $field_names = array_column($fields, 'name');
        
        $new_fields = [];
        
        if (!in_array('pin_type', $field_names)) {
            $new_fields['pin_type'] = array(
                'type' => 'ENUM',
                'constraint' => array('normal', 'marketing'),
                'default' => 'normal',
                'null' => false
            );
        }
        
        if (!in_array('marketing_points_expiry', $field_names)) {
            $new_fields['marketing_points_expiry'] = array(
                'type' => 'DATETIME',
                'null' => true
            );
        }
        
        if (!empty($new_fields)) {
            $this->dbforge->add_column('users', $new_fields);
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        $this->db->trans_start();
        
        // Hapus kolom jika ada
        $fields = $this->db->field_data('users');
        $field_names = array_column($fields, 'name');
        
        if (in_array('pin_type', $field_names)) {
            $this->dbforge->drop_column('users', 'pin_type');
        }
        
        if (in_array('marketing_points_expiry', $field_names)) {
            $this->dbforge->drop_column('users', 'marketing_points_expiry');
        }
        
        $this->db->trans_complete();
    }
}
