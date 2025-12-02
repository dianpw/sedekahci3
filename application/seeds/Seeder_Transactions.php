<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_Transactions
 * 
 * Seeder untuk mengelola data transaksi dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Transaksi pendaftaran member baru (dengan PIN Normal atau Marketing)
 * - Transaksi penarikan komisi ke akun Dana
 * - Transaksi admin fee dari pendaftaran PIN Normal
 * - Transaksi pembayaran bonus harian (Level 1-4)
 * 
 * Struktur komisi harian:
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * -------------------------------------------
 * Total Potensial Penghasilan: Rp 455.000
 */
class Seeder_Transactions {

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
        
        // Dapatkan ID member pertama (jika tidak ada member dengan username 'andi', ambil member pertama)
        $member = $CI->db->get_where('users', ['role' => 'member'], 1)->row_array();
        $member_id = $member ? $member['id_user'] : null;
        
        if (!$member_id) {
            // Jika tidak ada member, buat member dummy untuk transaksi
            $dummy_member_id = 'usr_' . bin2hex(random_bytes(8));
            $dummy_username = 'mbr_' . bin2hex(random_bytes(4));
            
            $CI->db->insert('users', [
                'id_user' => $dummy_member_id,
                'username' => $dummy_username,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'member',
                'sponsor_id' => $admin_id,
                'created_at' => date('Y-m-d H:i:s'),
                'is_active' => 1,
                'points' => 0,
                'empty_points' => 0
            ]);
            
            $CI->db->insert('user_profiles', [
                'id_user_profile' => 'prf_' . bin2hex(random_bytes(8)),
                'id_user' => $dummy_member_id,
                'full_name' => 'Member Dummy',
                'phone' => '081234567890',
                'email' => 'member@sedekah.com',
                'dana_account' => '081234567890',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            $member_id = $dummy_member_id;
        }
        
        // Data transaksi dummy
        $transactions = [
            [
                'id_transaction' => 'trx_' . bin2hex(random_bytes(8)),
                'id_user' => $admin_id,
                'amount' => 150000,
                'transaction_type' => 'admin_fee',
                'status' => 'success',
                'description' => 'Biaya admin dari pendaftaran member baru (PIN Normal)',
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
            ],
            [
                'id_transaction' => 'trx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'amount' => 100000,
                'transaction_type' => 'registration',
                'status' => 'success',
                'description' => 'Pembayaran pendaftaran member baru',
                'pin_type' => 'normal',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_transaction' => 'trx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'amount' => 75000,
                'transaction_type' => 'withdrawal',
                'status' => 'success',
                'description' => 'Penarikan komisi ke akun Dana',
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 days'))
            ],
            [
                'id_transaction' => 'trx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'amount' => 50000,
                'transaction_type' => 'withdrawal',
                'status' => 'pending',
                'description' => 'Permintaan penarikan komisi',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))
            ]
        ];
        
        foreach ($transactions as $transaction) {
            // Cek apakah transaksi sudah ada sebelumnya
            $existing = $CI->db->get_where('transactions', ['id_transaction' => $transaction['id_transaction']])->row();
            
            if (!$existing) {
                // Insert transaksi baru
                $CI->db->insert('transactions', $transaction);
            }
        }
        
        // Commit transaksi
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            $CI->db->trans_rollback();
            show_error('Seeder transactions gagal: ' . $error['message']);
        }
        
        echo "Seeder transactions berhasil.\n";
    }
}
