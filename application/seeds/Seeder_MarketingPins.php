<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_MarketingPins
 * 
 * Seeder untuk mengelola PIN Marketing dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - PIN Marketing dikeluarkan oleh admin untuk keperluan marketing
 * - Tidak menghasilkan komisi untuk sponsor atau upline
 * - Memiliki masa berlaku terbatas (misal 7 hari)
 * - Digunakan untuk mempercepat pertumbuhan jaringan
 */
class Seeder_MarketingPins {

    public function run() {
        // Dapatkan instance CodeIgniter
        $CI =& get_instance();
        $CI->load->database();
        
        // Mulai transaksi database
        $CI->db->trans_start();
        
        // Dapatkan ID admin
        $admin_query = $CI->db->get_where('users', ['role' => 'admin'])->row_array();
        $admin_id = $admin_query ? $admin_query['id_user'] : null;
        
        if (!$admin_id) {
            $CI->db->trans_rollback();
            show_error('Admin tidak ditemukan. Pastikan admin sudah dibuat sebelum menjalankan seeder ini.');
        }
        
        // Dapatkan ID member untuk contoh
        $andi_query = $CI->db->get_where('users', ['username' => 'andi'])->row_array();
        $budi_query = $CI->db->get_where('users', ['username' => 'budi'])->row_array();
        $citra_query = $CI->db->get_where('users', ['username' => 'citra'])->row_array();
        $dedi_query = $CI->db->get_where('users', ['username' => 'dedi'])->row_array();
        
        $andi_id = $andi_query ? $andi_query['id_user'] : null;
        $budi_id = $budi_query ? $budi_query['id_user'] : null;
        $citra_id = $citra_query ? $citra_query['id_user'] : null;
        $dedi_id = $dedi_query ? $dedi_query['id_user'] : null;
        
        // Data PIN Marketing dummy
        $marketing_pins = [
            [
                'id_pin' => 'mkt_' . bin2hex(random_bytes(8)),
                'pin_code' => 'MKP-' . strtoupper(bin2hex(random_bytes(4))),
                'issued_by' => $admin_id,
                'owner_id' => $andi_id,
                'is_used' => 0,
                'used_by' => null,
                'used_at' => null,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'expiry_date' => date('Y-m-d H:i:s', strtotime('+7 days'))
            ],
            [
                'id_pin' => 'mkt_' . bin2hex(random_bytes(8)),
                'pin_code' => 'MKP-' . strtoupper(bin2hex(random_bytes(4))),
                'issued_by' => $admin_id,
                'owner_id' => $admin_id, // Milik admin
                'is_used' => 0,
                'used_by' => null,
                'used_at' => null,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days')),
                'expiry_date' => date('Y-m-d H:i:s', strtotime('+7 days'))
            ],
            [
                'id_pin' => 'mkt_' . bin2hex(random_bytes(8)),
                'pin_code' => 'MKP-' . strtoupper(bin2hex(random_bytes(4))),
                'issued_by' => $admin_id,
                'owner_id' => $budi_id,
                'is_used' => 0,
                'used_by' => null,
                'used_at' => null,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'expiry_date' => date('Y-m-d H:i:s', strtotime('+7 days'))
            ],
            [
                'id_pin' => 'mkt_' . bin2hex(random_bytes(8)),
                'pin_code' => 'MKP-' . strtoupper(bin2hex(random_bytes(4))),
                'issued_by' => $admin_id,
                'owner_id' => $citra_id,
                'is_used' => 1,
                'used_by' => $CI->db->get_where('users', ['username' => 'new_member'])->row_array()['id_user'] ?? null,
                'used_at' => date('Y-m-d H:i:s', strtotime('-7 days')),
                'status' => 'inactive',
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'expiry_date' => date('Y-m-d H:i:s', strtotime('-7 days'))
            ],
            [
                'id_pin' => 'mkt_' . bin2hex(random_bytes(8)),
                'pin_code' => 'MKP-' . strtoupper(bin2hex(random_bytes(4))),
                'issued_by' => $admin_id,
                'owner_id' => $dedi_id,
                'is_used' => 0,
                'used_by' => null,
                'used_at' => null,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s', strtotime('-6 days')),
                'expiry_date' => date('Y-m-d H:i:s', strtotime('+7 days'))
            ]
        ];
        
        foreach ($marketing_pins as $pin) {
            // Pastikan owner_id tidak null sebelum insert
            if ($pin['owner_id']) {
                // Cek apakah PIN sudah ada sebelumnya
                $existing = $CI->db->get_where('marketing_pins', ['pin_code' => $pin['pin_code']])->row();
                
                if (!$existing) {
                    $CI->db->insert('marketing_pins', $pin);
                }
            }
        }
        
        // Commit transaksi
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            $CI->db->trans_rollback();
            show_error('Seeder marketing pins gagal: ' . $error['message']);
        }
        
        echo "Seeder marketing pins berhasil.\n";
    }
}
