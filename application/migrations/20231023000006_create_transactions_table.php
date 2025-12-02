<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_transactions_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('transactions')) {
            $this->dbforge->add_field(array(
                'id_transaction' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '25',
                    'null' => false
                ),
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'transaction_type' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null' => false
                ),
                'amount' => array(
                    'type' => 'INT',
                    'null' => false
                ),
                'status' => array(
                    'type' => 'ENUM',
                    'constraint' => array('pending', 'success', 'failed', 'cancelled'),
                    'default' => 'pending',
                    'null' => false
                ),
                'description' => array(
                    'type' => 'TEXT',
                    'null' => true
                ),
                'pin_type' => array(
                    'type' => 'ENUM',
                    'constraint' => array('normal', 'marketing'),
                    'null' => true
                ),
                'id_withdrawal' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '25',
                    'null' => true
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
            
            $this->dbforge->add_key('id_transaction', true);
            $this->dbforge->add_key('id_user');
            $this->dbforge->add_key('transaction_type');
            $this->dbforge->create_table('transactions', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign key
            $this->db->query('ALTER TABLE transactions ADD CONSTRAINT fk_transactions_user FOREIGN KEY (id_user) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('transactions')) {
            $this->db->query('ALTER TABLE transactions DROP FOREIGN KEY IF EXISTS fk_transactions_user');
            $this->dbforge->drop_table('transactions');
        }
    }
}
