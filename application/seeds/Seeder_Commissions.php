<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_Commissions
 * 
 * Seeder untuk mengelola data komisi dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * 
 * Total Potensial Penghasilan Harian: Rp 455.000
 */
class Seeder_Commissions {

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
        
        // Data komisi dummy - TANPA kolom description karena tidak ada di tabel
        $commissions = [
            [
                'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id, // Member yang menerima komisi
                'new_member_id' => $member_id, // Member baru yang didaftarkan
                'amount' => 25000,
                'level' => 1,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'new_member_id' => $member_id,
                'amount' => 25000,
                'level' => 2,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'new_member_id' => $member_id,
                'amount' => 25000,
                'level' => 3,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'new_member_id' => $member_id,
                'amount' => 10000,
                'level' => 4,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'new_member_id' => $member_id,
                'amount' => 25000,
                'level' => 1,
                'status' => 'paid',
                'paid_date' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_commission' => 'com_' . bin2hex(random_bytes(8)),
                'id_user' => $admin_id, // Admin menerima fee
                'new_member_id' => $member_id,
                'amount' => 15000,
                'level' => 0, // Admin fee tidak termasuk dalam level jaringan
                'status' => 'paid',
                'paid_date' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ]
        ];
        
        foreach ($commissions as $commission) {
            // Cek apakah komisi sudah ada sebelumnya
            $existing = $CI->db->get_where('commissions', ['id_commission' => $commission['id_commission']])->row();
            
            if (!$existing) {
                // Insert komisi baru - TIDAK TERMASUK description
                $CI->db->insert('commissions', [
                    'id_commission' => $commission['id_commission'],
                    'id_user' => $commission['id_user'],
                    'new_member_id' => $commission['new_member_id'],
                    'amount' => $commission['amount'],
                    'level' => $commission['level'],
                    'status' => $commission['status'],
                    'paid_date' => $commission['paid_date'] ?? null,
                    'created_at' => $commission['created_at']
                ]);
                
                // Update total_earned user jika komisi sudah dibayar
                if ($commission['status'] == 'paid') {
                    $CI->db->set('total_earned', 'total_earned + ' . $commission['amount'], FALSE);
                    $CI->db->where('id_user', $commission['id_user']);
                    $CI->db->update('users');
                }
            }
        }
        
        // Commit transaksi
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            $CI->db->trans_rollback();
            show_error('Seeder commissions gagal: ' . $error['message']);
        }
        
        echo "Seeder commissions berhasil.\n";
    }
}
