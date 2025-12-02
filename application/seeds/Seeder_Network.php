<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_Network
 * 
 * Seeder untuk mengelola struktur jaringan dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola struktur jaringan 4 level (Level 1-4)
 * - Level 1-3: Bonus Rp 25.000 per member yang mendaftar
 * - Level 4: Bonus Rp 10.000 per member yang mendaftar
 * - Total potensial penghasilan harian: Rp 455.000
 */
class Seeder_Network {

    public function run() {
        // Dapatkan instance CodeIgniter
        $CI =& get_instance();
        $CI->load->database();
        
        // Mulai transaksi database
        $CI->db->trans_start();
        
        // Dapatkan semua user
        $users = $CI->db->get('users')->result_array();
        
        foreach ($users as $user) {
            if ($user['role'] == 'member' && $user['sponsor_id']) {
                // Bangun struktur jaringan untuk member
                $this->build_network_structure($CI, $user['id_user'], $user['sponsor_id']);
            }
        }
        
        // Commit transaksi
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            $CI->db->trans_rollback();
            show_error('Seeder network gagal: ' . $error['message']);
        }
        
        echo "Seeder network berhasil.\n";
    }
    
    /**
     * Bangun struktur jaringan untuk user
     * 
     * @param object $CI Instance CodeIgniter
     * @param string $member_id ID member baru
     * @param string $sponsor_id ID sponsor
     */
    private function build_network_structure($CI, $member_id, $sponsor_id) {
        // Level 1 - Sponsor langsung
        $position = $this->find_available_position($CI, $sponsor_id, 1);
        $CI->db->insert('networks', [
            'id_network' => 'net_' . bin2hex(random_bytes(8)),
            'member_id' => $member_id,
            'sponsor_id' => $sponsor_id,
            'position' => $position,
            'level' => 1,
            'is_empty_point' => 0, // Tidak menggunakan PIN Marketing
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        // Level 2 - Sponsor dari sponsor
        $level2_sponsor = $this->get_sponsor($CI, $sponsor_id);
        if ($level2_sponsor) {
            $position = $this->find_available_position($CI, $level2_sponsor, 1);
            $CI->db->insert('networks', [
                'id_network' => 'net_' . bin2hex(random_bytes(8)),
                'member_id' => $member_id,
                'sponsor_id' => $level2_sponsor,
                'position' => $position,
                'level' => 2,
                'is_empty_point' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Level 3 - Sponsor dari sponsor dari sponsor
            $level3_sponsor = $this->get_sponsor($CI, $level2_sponsor);
            if ($level3_sponsor) {
                $position = $this->find_available_position($CI, $level3_sponsor, 1);
                $CI->db->insert('networks', [
                    'id_network' => 'net_' . bin2hex(random_bytes(8)),
                    'member_id' => $member_id,
                    'sponsor_id' => $level3_sponsor,
                    'position' => $position,
                    'level' => 3,
                    'is_empty_point' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                // Level 4 - Sponsor dari sponsor dari sponsor dari sponsor
                $level4_sponsor = $this->get_sponsor($CI, $level3_sponsor);
                if ($level4_sponsor) {
                    $position = $this->find_available_position($CI, $level4_sponsor, 1);
                    $CI->db->insert('networks', [
                        'id_network' => 'net_' . bin2hex(random_bytes(8)),
                        'member_id' => $member_id,
                        'sponsor_id' => $level4_sponsor,
                        'position' => $position,
                        'level' => 4,
                        'is_empty_point' => 0,
                        'created_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
    }
    
    /**
     * Dapatkan sponsor dari user
     * 
     * @param object $CI Instance CodeIgniter
     * @param string $user_id ID user
     * @return string|null ID sponsor jika ditemukan
     */
    private function get_sponsor($CI, $user_id) {
        $user = $CI->db->get_where('users', ['id_user' => $user_id])->row_array();
        return $user ? $user['sponsor_id'] : null;
    }
    
    /**
     * Temukan posisi yang tersedia di jaringan sponsor
     * 
     * @param object $CI Instance CodeIgniter
     * @param string $sponsor_id ID sponsor
     * @param int $level Level jaringan
     * @return int Posisi yang tersedia (1-6)
     */
    private function find_available_position($CI, $sponsor_id, $level) {
        $positions = $CI->db->get_where('networks', ['sponsor_id' => $sponsor_id, 'level' => $level])->result_array();
        $used_positions = array_column($positions, 'position');
        
        // Temukan posisi kosong pertama
        for ($i = 1; $i <= 6; $i++) {
            if (!in_array($i, $used_positions)) {
                return $i;
            }
        }
        
        // Jika semua posisi penuh, kembalikan posisi 6 (sebagai fallback)
        return 6;
    }
}
