<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_networks_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('networks')) {
            $this->dbforge->add_field(array(
                'id_network' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'member_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'sponsor_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'position' => array(
                    'type' => 'INT',
                    'null' => false
                ),
                'level' => array(
                    'type' => 'INT',
                    'constraint' => '1',
                    'null' => false
                ),
                'is_empty_point' => array(
                    'type' => 'TINYINT',
                    'constraint' => '1',
                    'default' => '0',
                    'null' => false
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                )
            ));
            
            $this->dbforge->add_key('id_network', true);
            $this->dbforge->add_key('member_id');
            $this->dbforge->add_key('sponsor_id');
            $this->dbforge->create_table('networks', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign keys
            $this->db->query('ALTER TABLE networks ADD CONSTRAINT fk_networks_member FOREIGN KEY (member_id) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE networks ADD CONSTRAINT fk_networks_sponsor FOREIGN KEY (sponsor_id) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('networks')) {
            $this->db->query('ALTER TABLE networks DROP FOREIGN KEY IF EXISTS fk_networks_member');
            $this->db->query('ALTER TABLE networks DROP FOREIGN KEY IF EXISTS fk_networks_sponsor');
            $this->dbforge->drop_table('networks');
        }
    }
}
