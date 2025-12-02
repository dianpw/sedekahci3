<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_user_profiles_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('user_profiles')) {
            $this->dbforge->add_field(array(
                'id_user_profile' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'full_name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => false
                ),
                'phone' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '20',
                    'null' => true
                ),
                'email' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => true
                ),
                'dana_account' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null' => true
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'null' => true
                )
            ));
            
            $this->dbforge->add_key('id_user_profile', true);
            $this->dbforge->add_key('id_user');
            $this->dbforge->create_table('user_profiles', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign key
            $this->db->query('ALTER TABLE user_profiles ADD CONSTRAINT fk_user_profiles_user FOREIGN KEY (id_user) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('user_profiles')) {
            $this->db->query('ALTER TABLE user_profiles DROP FOREIGN KEY IF EXISTS fk_user_profiles_user');
            $this->dbforge->drop_table('user_profiles');
        }
    }
}
