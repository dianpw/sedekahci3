<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_commissions_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('commissions')) {
            $this->dbforge->add_field(array(
                'id_commission' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'new_member_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'amount' => array(
                    'type' => 'INT',
                    'null' => false
                ),
                'level' => array(
                    'type' => 'INT',
                    'constraint' => '1',
                    'null' => false
                ),
                'commission_type' => array(
                    'type' => 'ENUM',
                    'constraint' => array('from_normal_pin', 'from_marketing_pin'),
                    'default' => 'from_normal_pin',
                    'null' => false
                ),
                'status' => array(
                    'type' => 'ENUM',
                    'constraint' => array('pending', 'paid', 'cancelled'),
                    'default' => 'pending',
                    'null' => false
                ),
                'paid_date' => array(
                    'type' => 'DATETIME',
                    'null' => true
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                )
            ));
            
            $this->dbforge->add_key('id_commission', true);
            $this->dbforge->add_key('id_user');
            $this->dbforge->add_key('new_member_id');
            $this->dbforge->add_key('level');
            $this->dbforge->create_table('commissions', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign keys
            $this->db->query('ALTER TABLE commissions ADD CONSTRAINT fk_commissions_user FOREIGN KEY (id_user) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE commissions ADD CONSTRAINT fk_commissions_new_member FOREIGN KEY (new_member_id) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('commissions')) {
            $this->db->query('ALTER TABLE commissions DROP FOREIGN KEY IF EXISTS fk_commissions_user');
            $this->db->query('ALTER TABLE commissions DROP FOREIGN KEY IF EXISTS fk_commissions_new_member');
            $this->dbforge->drop_table('commissions');
        }
    }
}
