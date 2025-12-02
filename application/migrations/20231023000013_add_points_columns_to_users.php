<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_points_columns_to_users extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        // Cek apakah tabel users ada
        if (!$this->db->table_exists('users')) {
            $this->db->trans_rollback();
            show_error('Tabel users tidak ditemukan');
        }
        
        // Cek apakah kolom sudah ada sebelum menambahkan
        $fields = $this->db->field_data('users');
        $field_names = array_column($fields, 'name');
        
        $new_fields = [];
        
        if (!in_array('points', $field_names)) {
            $new_fields['points'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!in_array('empty_points', $field_names)) {
            $new_fields['empty_points'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!in_array('empty_points_expiry', $field_names)) {
            $new_fields['empty_points_expiry'] = array(
                'type' => 'DATETIME',
                'null' => true
            );
        }
        
        if (!in_array('total_earned', $field_names)) {
            $new_fields['total_earned'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!in_array('total_withdrawn', $field_names)) {
            $new_fields['total_withdrawn'] = array(
                'type' => 'INT',
                'default' => '0',
                'null' => false
            );
        }
        
        if (!empty($new_fields)) {
            $this->dbforge->add_column('users', $new_fields);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            show_error('Gagal menambahkan kolom ke tabel users: ' . $error['message']);
        }
    }

    public function down() {
        $this->db->trans_start();
        
        $this->dbforge->drop_column('users', 'points');
        $this->dbforge->drop_column('users', 'empty_points');
        $this->dbforge->drop_column('users', 'empty_points_expiry');
        $this->dbforge->drop_column('users', 'total_earned');
        $this->dbforge->drop_column('users', 'total_withdrawn');
        
        $this->db->trans_complete();
    }
}
