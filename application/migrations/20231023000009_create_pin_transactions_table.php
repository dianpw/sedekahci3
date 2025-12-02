<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_pin_transactions_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('pin_transactions')) {
            $this->dbforge->add_field(array(
                'id_pin_transaction' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '25',
                    'null' => false
                ),
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'target_user_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => true
                ),
                'transaction_type' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '30',
                    'null' => false
                ),
                'normal_points' => array(
                    'type' => 'INT',
                    'default' => '0',
                    'null' => false
                ),
                'marketing_points' => array(
                    'type' => 'INT',
                    'default' => '0',
                    'null' => false
                ),
                'description' => array(
                    'type' => 'TEXT',
                    'null' => true
                ),
                'status' => array(
                    'type' => 'ENUM',
                    'constraint' => array('completed', 'pending', 'cancelled'),
                    'default' => 'completed',
                    'null' => false
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                ),
                'deleted_at' => array(
                    'type' => 'DATETIME',
                    'null' => true
                )
            ));
            
            $this->dbforge->add_key('id_pin_transaction', true);
            $this->dbforge->add_key('id_user');
            $this->dbforge->add_key('target_user_id');
            $this->dbforge->add_key('transaction_type');
            $this->dbforge->create_table('pin_transactions', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign keys
            $this->db->query('ALTER TABLE pin_transactions ADD CONSTRAINT fk_pin_transactions_user FOREIGN KEY (id_user) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE pin_transactions ADD CONSTRAINT fk_pin_transactions_target FOREIGN KEY (target_user_id) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('pin_transactions')) {
            $this->db->query('ALTER TABLE pin_transactions DROP FOREIGN KEY IF EXISTS fk_pin_transactions_user');
            $this->db->query('ALTER TABLE pin_transactions DROP FOREIGN KEY IF EXISTS fk_pin_transactions_target');
            $this->dbforge->drop_table('pin_transactions');
        }
    }
}
