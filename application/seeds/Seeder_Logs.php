<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_Logs
 * 
 * Seeder untuk mengelola data log aktivitas dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mencatat semua aktivitas penting (login, logout, pendaftaran, penarikan)
 * - Digunakan untuk audit dan troubleshooting sistem
 * - Menyimpan informasi penting seperti IP address dan user agent
 * - Memastikan integritas sistem jaringan matahari unlimited titik
 */
class Seeder_Logs {

    public function run() {
        // Dapatkan instance CodeIgniter
        $CI =& get_instance();
        
        // Load database
        $CI->load->database();
        
        // Mulai transaksi database
        $CI->db->trans_start();
        
        // Dapatkan ID admin
        $admin = $CI->db->get_where('users', ['role' => 'admin'])->row_array();
        $admin_id = $admin ? $admin['id_user'] : null;
        
        if (!$admin_id) {
            $CI->db->trans_rollback();
            show_error('Admin tidak ditemukan. Pastikan admin sudah dibuat sebelum menjalankan seeder ini.');
        }
        
        // Dapatkan ID member pertama
        $member = $CI->db->get_where('users', ['role' => 'member'], 1)->row_array();
        $member_id = $member ? $member['id_user'] : null;
        
        if (!$member_id) {
            $CI->db->trans_rollback();
            show_error('Member tidak ditemukan. Pastikan member sudah dibuat sebelum menjalankan seeder ini.');
        }
        
        // Data log aktivitas dummy
        $logs = [
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $admin_id,
                'admin_id' => null,
                'action' => 'login',
                'description' => 'Login admin ke sistem',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'log_type' => 'admin',
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $admin_id,
                'admin_id' => null,
                'action' => 'create_member',
                'description' => 'Membuat member baru melalui admin panel',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'log_type' => 'admin',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'login',
                'description' => 'Login member ke sistem',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'registration',
                'description' => 'Mendaftarkan member baru ke jaringan',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-7 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'withdrawal',
                'description' => 'Mengajukan permintaan penarikan komisi',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-6 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'commission_payment',
                'description' => 'Pembayaran komisi harian sebesar Rp 25.000',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'system',
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'pin_transfer',
                'description' => 'Transfer 1 PIN Normal ke member lain',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'marketing_pin_used',
                'description' => 'Menggunakan PIN Marketing untuk pendaftaran member baru',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'product_access',
                'description' => 'Mengakses produk digital "Panduan Pemasaran"',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ],
            [
                'id_log' => 'log_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'admin_id' => null,
                'action' => 'logout',
                'description' => 'Logout dari sistem',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'log_type' => 'user',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))
            ]
        ];
        
        foreach ($logs as $log) {
            // Cek apakah log sudah ada sebelumnya
            $existing = $CI->db->get_where('logs', ['id_log' => $log['id_log']])->row();
            
            if (!$existing) {
                // Insert log aktivitas baru
                $CI->db->insert('logs', $log);
            }
        }
        
        // Commit transaksi
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            $CI->db->trans_rollback();
            show_error('Seeder logs gagal: ' . $error['message']);
        }
        
        echo "Seeder logs berhasil.\n";
    }
}
