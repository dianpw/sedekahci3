<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_products_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('products')) {
            $this->dbforge->add_field(array(
                'id_product' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'product_name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => false
                ),
                'product_description' => array(
                    'type' => 'TEXT',
                    'null' => true
                ),
                'file_path' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => false
                ),
                'file_type' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '20',
                    'null' => false
                ),
                'file_size' => array(
                    'type' => 'INT',
                    'null' => false
                ),
                'is_active' => array(
                    'type' => 'TINYINT',
                    'constraint' => '1',
                    'default' => '1',
                    'null' => false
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
            
            $this->dbforge->add_key('id_product', true);
            $this->dbforge->create_table('products', TRUE, array('ENGINE' => 'InnoDB'));
        }
        
        $this->db->trans_complete();
    }

    public function down() {
        if ($this->db->table_exists('products')) {
            $this->dbforge->drop_table('products');
        }
    }
}
