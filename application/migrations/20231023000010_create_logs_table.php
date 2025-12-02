<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_logs_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('logs')) {
            $this->dbforge->add_field(array(
                'id_log' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '25',
                    'null' => false
                ),
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => true
                ),
                'admin_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => true
                ),
                'action' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null' => false
                ),
                'description' => array(
                    'type' => 'TEXT',
                    'null' => true
                ),
                'ip_address' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '45',
                    'null' => true
                ),
                'user_agent' => array(
                    'type' => 'TEXT',
                    'null' => true
                ),
                'log_type' => array(
                    'type' => 'ENUM',
                    'constraint' => array('user', 'admin', 'system'),
                    'default' => 'user',
                    'null' => false
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                )
            ));
            
            $this->dbforge->add_key('id_log', true);
            $this->dbforge->add_key('id_user');
            $this->dbforge->add_key('admin_id');
            $this->dbforge->add_key('action');
            $this->dbforge->create_table('logs', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign keys
            $this->db->query('ALTER TABLE logs ADD CONSTRAINT fk_logs_user FOREIGN KEY (id_user) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE logs ADD CONSTRAINT fk_logs_admin FOREIGN KEY (admin_id) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('logs')) {
            $this->db->query('ALTER TABLE logs DROP FOREIGN KEY IF EXISTS fk_logs_user');
            $this->db->query('ALTER TABLE logs DROP FOREIGN KEY IF EXISTS fk_logs_admin');
            $this->dbforge->drop_table('logs');
        }
    }
}
