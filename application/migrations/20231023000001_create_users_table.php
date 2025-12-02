<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_users_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        // Cek apakah tabel sudah ada sebelum membuat
        if (!$this->db->table_exists('users')) {
            $this->dbforge->add_field(array(
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'username' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false,
                    'unique' => true
                ),
                'password' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => false
                ),
                'role' => array(
                    'type' => 'ENUM',
                    'constraint' => array('admin', 'member'),
                    'default' => 'member',
                    'null' => false
                ),
                'sponsor_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => true
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'null' => true
                ),
                'deleted_at' => array(
                    'type' => 'DATETIME',
                    'null' => true
                ),
                'is_active' => array(
                    'type' => 'TINYINT',
                    'constraint' => '1',
                    'default' => '1',
                    'null' => false
                ),
                'points' => array(  // Kolom yang diperlukan
                    'type' => 'INT',
                    'default' => '0',
                    'null' => false
                ),
                'empty_points' => array(  // Kolom yang diperlukan
                    'type' => 'INT',
                    'default' => '0',
                    'null' => false
                ),
                'empty_points_expiry' => array(  // Kolom yang diperlukan
                    'type' => 'DATETIME',
                    'null' => true
                ),
                'total_earned' => array(  // Kolom tambahan untuk komisi
                    'type' => 'INT',
                    'default' => '0',
                    'null' => false
                ),
                'total_withdrawn' => array(  // Kolom tambahan untuk penarikan
                    'type' => 'INT',
                    'default' => '0',
                    'null' => false
                )
            ));
            
            $this->dbforge->add_key('id_user', true);
            $this->dbforge->create_table('users', TRUE, array('ENGINE' => 'InnoDB'));
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('users')) {
            $this->dbforge->drop_table('users');
        }
    }
}
