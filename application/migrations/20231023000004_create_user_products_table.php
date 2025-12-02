<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_user_products_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('user_products')) {
            $this->dbforge->add_field(array(
                'id_user_product' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'id_user' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'id_product' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'access_granted_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                ),
                'access_status' => array(
                    'type' => 'ENUM',
                    'constraint' => array('active', 'inactive'),
                    'default' => 'active',
                    'null' => false
                ),
                'access_expired_at' => array(
                    'type' => 'DATETIME',
                    'null' => true
                )
            ));
            
            $this->dbforge->add_key('id_user_product', true);
            $this->dbforge->add_key('id_user');
            $this->dbforge->add_key('id_product');
            $this->dbforge->create_table('user_products', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Foreign keys
            $this->db->query('ALTER TABLE user_products ADD CONSTRAINT fk_user_products_user FOREIGN KEY (id_user) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE user_products ADD CONSTRAINT fk_user_products_product FOREIGN KEY (id_product) REFERENCES products(id_product)');
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('user_products')) {
            $this->db->query('ALTER TABLE user_products DROP FOREIGN KEY IF EXISTS fk_user_products_user');
            $this->db->query('ALTER TABLE user_products DROP FOREIGN KEY IF EXISTS fk_user_products_product');
            $this->dbforge->drop_table('user_products');
        }
    }
}
