<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Tidak perlu extends Seeder karena kita akan memanggil library Seeder
class Seeder_Users {

    public function run() {
        // Load CI instance
        $CI =& get_instance();
        $CI->load->database();
        $CI->load->model('UserModel');
        $CI->load->model('NetworkModel');
        $CI->load->model('CommissionModel');
        $CI->load->model('TransactionModel');
        $CI->load->model('ProductModel');
        $CI->load->model('LogModel');
        
        $CI->db->trans_start();
        
        // Helper function untuk generate ID
        function generate_id() {
            $prefix = 'SED-';
            $digits = mt_rand(100000, 999999);
            return $prefix . $digits;
        }
        
        // Waktu sekarang
        $now = date('Y-m-d H:i:s');
        
        // Buat admin user
        $admin_id = generate_id();
        $CI->db->insert('users', [
            'id_user' => $admin_id,
            'username' => $admin_id,
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'sponsor_id' => null,
            'created_at' => $now,
            'is_active' => 1,
            'points' => 1000,
            'empty_points' => 50,
            'empty_points_expiry' => date('Y-m-d H:i:s', strtotime('+7 days')),
            'total_earned' => 0,
            'total_withdrawn' => 0
        ]);
        
        $CI->db->insert('user_profiles', [
            'id_user_profile' => 'PRF-' . mt_rand(100000, 999999),
            'id_user' => $admin_id,
            'full_name' => 'Admin Program Sedekah',
            'phone' => '081234567890',
            'email' => 'admin@sedekah.com',
            'dana_account' => '081234567890',
            'created_at' => $now
        ]);
        
        // Buat member sponsor utama (Andi Pratama)
        $andi_id = generate_id();
        $CI->db->insert('users', [
            'id_user' => $andi_id,
            'username' => $andi_id,
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'member',
            'sponsor_id' => $admin_id,
            'created_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
            'is_active' => 1,
            'points' => 10,
            'empty_points' => 5,
            'empty_points_expiry' => date('Y-m-d H:i:s', strtotime('+7 days')),
            'total_earned' => 0,
            'total_withdrawn' => 0
        ]);
        
        $CI->db->insert('user_profiles', [
            'id_user_profile' => 'PRF-' . mt_rand(100000, 999999),
            'id_user' => $andi_id,
            'full_name' => 'Andi Pratama',
            'phone' => '081234567891',
            'email' => 'andi@sedekah.com',
            'dana_account' => '081234567891',
            'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
        ]);
        
        // Buat member level 1 (langsung dari sponsor)
        $level1_members = [
            ['name' => 'Budi Santoso', 'phone' => '081234567892', 'email' => 'budi@sedekah.com', 'dana' => '081234567892'],
            ['name' => 'Citra Dewi', 'phone' => '081234567893', 'email' => 'citra@sedekah.com', 'dana' => '081234567893'],
            ['name' => 'Dedi Kusuma', 'phone' => '081234567894', 'email' => 'dedi@sedekah.com', 'dana' => '081234567894'],
            ['name' => 'Eka Putra', 'phone' => '081234567895', 'email' => 'eka@sedekah.com', 'dana' => '081234567895'],
            ['name' => 'Fajar Nugraha', 'phone' => '081234567896', 'email' => 'fajar@sedekah.com', 'dana' => '081234567896'],
            ['name' => 'Gita Wijaya', 'phone' => '081234567897', 'email' => 'gita@sedekah.com', 'dana' => '081234567897']
        ];
        
        foreach ($level1_members as $index => $member) {
            $member_id = generate_id();
            $CI->db->insert('users', [
                'id_user' => $member_id,
                'username' => $member_id,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $andi_id,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (9 - $index) . ' days')),
                'is_active' => 1,
                'points' => 1,
                'empty_points' => 0,
                'empty_points_expiry' => null,
                'total_earned' => 0,
                'total_withdrawn' => 0
            ]);
            
            $CI->db->insert('user_profiles', [
                'id_user_profile' => 'PRF-' . mt_rand(100000, 999999),
                'id_user' => $member_id,
                'full_name' => $member['name'],
                'phone' => $member['phone'],
                'email' => $member['email'],
                'dana_account' => $member['dana'],
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (9 - $index) . ' days'))
            ]);
        }
        
        // Buat member level 2 (dari member level 1)
        $level2_members = [
            ['name' => 'M1', 'phone' => '081234567898', 'email' => 'm1@sedekah.com', 'dana' => '081234567898', 'sponsor' => $level1_members[0]['name']],
            ['name' => 'M2', 'phone' => '081234567899', 'email' => 'm2@sedekah.com', 'dana' => '081234567899', 'sponsor' => $level1_members[0]['name']],
            ['name' => 'M3', 'phone' => '081234567800', 'email' => 'm3@sedekah.com', 'dana' => '081234567800', 'sponsor' => $level1_members[1]['name']],
            ['name' => 'M4', 'phone' => '081234567801', 'email' => 'm4@sedekah.com', 'dana' => '081234567801', 'sponsor' => $level1_members[1]['name']],
            ['name' => 'M5', 'phone' => '081234567802', 'email' => 'm5@sedekah.com', 'dana' => '081234567802', 'sponsor' => $level1_members[2]['name']],
            ['name' => 'M6', 'phone' => '081234567803', 'email' => 'm6@sedekah.com', 'dana' => '081234567803', 'sponsor' => $level1_members[2]['name']]
        ];
        
        foreach ($level2_members as $index => $member) {
            $member_id = generate_id();
            $sponsor_id = $this->get_user_id_by_name($member['sponsor'], $CI);
            
            $CI->db->insert('users', [
                'id_user' => $member_id,
                'username' => $member_id,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $sponsor_id,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (7 - $index) . ' days')),
                'is_active' => 1,
                'points' => 1,
                'empty_points' => 0,
                'empty_points_expiry' => null,
                'total_earned' => 0,
                'total_withdrawn' => 0
            ]);
            
            $CI->db->insert('user_profiles', [
                'id_user_profile' => 'PRF-' . mt_rand(100000, 999999),
                'id_user' => $member_id,
                'full_name' => $member['name'],
                'phone' => $member['phone'],
                'email' => $member['email'],
                'dana_account' => $member['dana'],
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (7 - $index) . ' days'))
            ]);
        }
        
        // Buat member level 3 (dari member level 2)
        $level3_members = [
            ['name' => 'N1', 'phone' => '081234567804', 'email' => 'n1@sedekah.com', 'dana' => '081234567804', 'sponsor' => $level2_members[0]['name']],
            ['name' => 'N2', 'phone' => '081234567805', 'email' => 'n2@sedekah.com', 'dana' => '081234567805', 'sponsor' => $level2_members[0]['name']],
            ['name' => 'N3', 'phone' => '081234567806', 'email' => 'n3@sedekah.com', 'dana' => '081234567806', 'sponsor' => $level2_members[1]['name']],
            ['name' => 'N4', 'phone' => '081234567807', 'email' => 'n4@sedekah.com', 'dana' => '081234567807', 'sponsor' => $level2_members[1]['name']],
            ['name' => 'N5', 'phone' => '081234567808', 'email' => 'n5@sedekah.com', 'dana' => '081234567808', 'sponsor' => $level2_members[2]['name']]
        ];
        
        foreach ($level3_members as $index => $member) {
            $member_id = generate_id();
            $sponsor_id = $this->get_user_id_by_name($member['sponsor'], $CI);
            
            $CI->db->insert('users', [
                'id_user' => $member_id,
                'username' => $member_id,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $sponsor_id,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (5 - $index) . ' days')),
                'is_active' => 1,
                'points' => 1,
                'empty_points' => 0,
                'empty_points_expiry' => null,
                'total_earned' => 0,
                'total_withdrawn' => 0
            ]);
            
            $CI->db->insert('user_profiles', [
                'id_user_profile' => 'PRF-' . mt_rand(100000, 999999),
                'id_user' => $member_id,
                'full_name' => $member['name'],
                'phone' => $member['phone'],
                'email' => $member['email'],
                'dana_account' => $member['dana'],
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (5 - $index) . ' days'))
            ]);
        }
        
        // Buat member level 4 (dari member level 3)
        $level4_members = [
            ['name' => 'P1', 'phone' => '081234567809', 'email' => 'p1@sedekah.com', 'dana' => '081234567809', 'sponsor' => $level3_members[0]['name']],
            ['name' => 'P2', 'phone' => '081234567810', 'email' => 'p2@sedekah.com', 'dana' => '081234567810', 'sponsor' => $level3_members[0]['name']],
            ['name' => 'P3', 'phone' => '081234567811', 'email' => 'p3@sedekah.com', 'dana' => '081234567811', 'sponsor' => $level3_members[1]['name']]
        ];
        
        foreach ($level4_members as $index => $member) {
            $member_id = generate_id();
            $sponsor_id = $this->get_user_id_by_name($member['sponsor'], $CI);
            
            $CI->db->insert('users', [
                'id_user' => $member_id,
                'username' => $member_id,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $sponsor_id,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (3 - $index) . ' days')),
                'is_active' => 1,
                'points' => 1,
                'empty_points' => 0,
                'empty_points_expiry' => null,
                'total_earned' => 0,
                'total_withdrawn' => 0
            ]);
            
            $CI->db->insert('user_profiles', [
                'id_user_profile' => 'PRF-' . mt_rand(100000, 999999),
                'id_user' => $member_id,
                'full_name' => $member['name'],
                'phone' => $member['phone'],
                'email' => $member['email'],
                'dana_account' => $member['dana'],
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . (3 - $index) . ' days'))
            ]);
        }
        
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            show_error('Seeder users gagal');
        }
        
        echo "Seeder users berhasil.\n";
    }
    
    /**
     * Helper untuk mendapatkan ID user berdasarkan nama
     * 
     * @param string $name Nama lengkap user
     * @param object $CI Instance CodeIgniter
     * @return string|null ID user jika ditemukan
     */
    private function get_user_id_by_name($name, $CI) {
        $CI->db->select('u.id_user');
        $CI->db->from('users u');
        $CI->db->join('user_profiles up', 'u.id_user = up.id_user');
        $CI->db->where('up.full_name', $name);
        $query = $CI->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row()->id_user;
        }
        
        return null;
    }
}
