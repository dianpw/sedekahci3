<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_marketing_pins_table extends CI_Migration {

    public function up() {
        $this->db->trans_start();
        
        if (!$this->db->table_exists('marketing_pins')) {
            $this->dbforge->add_field(array(
                'id_pin' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'pin_code' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '20',
                    'null' => false,
                    'unique' => true  // Ini akan membuat UNIQUE KEY otomatis
                ),
                'issued_by' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => false
                ),
                'owner_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => true
                ),
                'is_used' => array(
                    'type' => 'TINYINT',
                    'constraint' => '1',
                    'default' => '0',
                    'null' => false
                ),
                'used_by' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '15',
                    'null' => true
                ),
                'used_at' => array(
                    'type' => 'DATETIME',
                    'null' => true
                ),
                'status' => array(
                    'type' => 'ENUM',
                    'constraint' => array('active', 'inactive', 'expired'),
                    'default' => 'active',
                    'null' => false
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => false
                ),
                'expiry_date' => array(
                    'type' => 'DATETIME',
                    'null' => true
                )
            ));
            
            $this->dbforge->add_key('id_pin', true);  // Primary key
            
            // Tidak perlu menambahkan KEY pin_code karena sudah UNIQUE
            // $this->dbforge->add_key('pin_code');  // Komentari baris ini
            
            $this->dbforge->add_key('owner_id');
            $this->dbforge->add_key('issued_by');
            $this->dbforge->add_key('status');
            
            $this->dbforge->create_table('marketing_pins', TRUE, array('ENGINE' => 'InnoDB'));
            
            // Tambahkan foreign key
            $this->db->query('ALTER TABLE marketing_pins ADD CONSTRAINT fk_marketing_pins_issued_by FOREIGN KEY (issued_by) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE marketing_pins ADD CONSTRAINT fk_marketing_pins_owner FOREIGN KEY (owner_id) REFERENCES users(id_user)');
            $this->db->query('ALTER TABLE marketing_pins ADD CONSTRAINT fk_marketing_pins_used_by FOREIGN KEY (used_by) REFERENCES users(id_user)');
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            show_error('Gagal membuat tabel marketing_pins: ' . $error['message']);
        }
    }

    public function down() {
        if ($this->db->table_exists('marketing_pins')) {
            $this->db->trans_start();
            
            // Hapus foreign key terlebih dahulu
            $this->db->query('ALTER TABLE marketing_pins DROP FOREIGN KEY IF EXISTS fk_marketing_pins_issued_by');
            $this->db->query('ALTER TABLE marketing_pins DROP FOREIGN KEY IF EXISTS fk_marketing_pins_owner');
            $this->db->query('ALTER TABLE marketing_pins DROP FOREIGN KEY IF EXISTS fk_marketing_pins_used_by');
            
            $this->dbforge->drop_table('marketing_pins');
            $this->db->trans_complete();
        }
    }
}
