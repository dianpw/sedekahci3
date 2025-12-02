<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_PinTransactions
 * 
 * Seeder untuk mengelola transaksi PIN (Normal dan Marketing) dalam sistem Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Transaksi pembelian PIN Normal oleh member
 * - Transaksi transfer PIN Normal antar member
 * - Transaksi penukaran PIN Normal untuk pendaftaran member baru
 * - Transaksi penukaran PIN Marketing untuk pendaftaran member baru
 * - Transaksi pemberian PIN Marketing oleh admin
 * 
 * Struktur komisi harian:
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * -------------------------------------------
 * Total Potensial Penghasilan: Rp 455.000
 */
class Seeder_PinTransactions {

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
        
        // Data transaksi PIN dummy
        $pin_transactions = [
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $admin_id,
                'target_user_id' => $member_id,
                'transaction_type' => 'transfer_out',
                'points_added' => 0,
                'points_removed' => 1,
                'empty_points_added' => 0,
                'empty_points_removed' => 0,
                'description' => 'Transfer 1 PIN Normal ke member',
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'target_user_id' => $admin_id,
                'transaction_type' => 'transfer_in',
                'points_added' => 1,
                'points_removed' => 0,
                'empty_points_added' => 0,
                'empty_points_removed' => 0,
                'description' => 'Transfer 1 PIN Normal dari admin',
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'target_user_id' => null,
                'transaction_type' => 'redeem',
                'points_added' => 0,
                'points_removed' => 1,
                'empty_points_added' => 0,
                'empty_points_removed' => 0,
                'description' => 'Penukaran 1 PIN Normal untuk pendaftaran member baru',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'target_user_id' => null,
                'transaction_type' => 'admin_grant',
                'points_added' => 0,
                'points_removed' => 0,
                'empty_points_added' => 5,
                'empty_points_removed' => 0,
                'description' => 'Pemberian 5 PIN Marketing oleh admin',
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $admin_id,
                'target_user_id' => $member_id,
                'transaction_type' => 'transfer_out',
                'points_added' => 0,
                'points_removed' => 0,
                'empty_points_added' => 0,
                'empty_points_removed' => 3,
                'description' => 'Transfer 3 PIN Marketing ke member',
                'created_at' => date('Y-m-d H:i:s', strtotime('-7 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'target_user_id' => $admin_id,
                'transaction_type' => 'transfer_in',
                'points_added' => 0,
                'points_removed' => 0,
                'empty_points_added' => 3,
                'empty_points_removed' => 0,
                'description' => 'Transfer 3 PIN Marketing dari admin',
                'created_at' => date('Y-m-d H:i:s', strtotime('-7 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'target_user_id' => null,
                'transaction_type' => 'redeem_marketing',
                'points_added' => 0,
                'points_removed' => 0,
                'empty_points_added' => 0,
                'empty_points_removed' => 1,
                'description' => 'Penukaran 1 PIN Marketing untuk pendaftaran member baru',
                'created_at' => date('Y-m-d H:i:s', strtotime('-6 days'))
            ],
            [
                'id_pin_transaction' => 'ptrx_' . bin2hex(random_bytes(8)),
                'id_user' => $member_id,
                'target_user_id' => $admin_id,
                'transaction_type' => 'purchase',
                'points_added' => 10,
                'points_removed' => 0,
                'empty_points_added' => 0,
                'empty_points_removed' => 0,
                'description' => 'Pembelian 10 PIN Normal dari admin',
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
            ]
        ];
        
        foreach ($pin_transactions as $transaction) {
            // Cek apakah transaksi sudah ada sebelumnya
            $existing = $CI->db->get_where('pin_transactions', ['id_pin_transaction' => $transaction['id_pin_transaction']])->row();
            
            if (!$existing) {
                // Insert transaksi PIN baru
                $CI->db->insert('pin_transactions', $transaction);
                
                // Update saldo PIN di tabel users sesuai transaksi
                if ($transaction['points_added'] > 0 || $transaction['points_removed'] > 0) {
                    $CI->db->set('points', 'points + ' . $transaction['points_added'] . ' - ' . $transaction['points_removed'], FALSE);
                    $CI->db->where('id_user', $transaction['id_user']);
                    $CI->db->update('users');
                }
                
                if ($transaction['empty_points_added'] > 0 || $transaction['empty_points_removed'] > 0) {
                    $CI->db->set('empty_points', 'empty_points + ' . $transaction['empty_points_added'] . ' - ' . $transaction['empty_points_removed'], FALSE);
                    $CI->db->where('id_user', $transaction['id_user']);
                    $CI->db->update('users');
                }
                
                // Jika transaksi transfer, update juga target user
                if ($transaction['target_user_id'] && 
                    ($transaction['transaction_type'] == 'transfer_in' || $transaction['transaction_type'] == 'transfer_out')) {
                    if ($transaction['points_added'] > 0 || $transaction['points_removed'] > 0) {
                        $CI->db->set('points', 'points + ' . $transaction['points_added'] . ' - ' . $transaction['points_removed'], FALSE);
                        $CI->db->where('id_user', $transaction['target_user_id']);
                        $CI->db->update('users');
                    }
                    
                    if ($transaction['empty_points_added'] > 0 || $transaction['empty_points_removed'] > 0) {
                        $CI->db->set('empty_points', 'empty_points + ' . $transaction['empty_points_added'] . ' - ' . $transaction['empty_points_removed'], FALSE);
                        $CI->db->where('id_user', $transaction['target_user_id']);
                        $CI->db->update('users');
                    }
                }
            }
        }
        
        // Commit transaksi
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            $CI->db->trans_rollback();
            show_error('Seeder pin transactions gagal: ' . $error['message']);
        }
        
        echo "Seeder pin transactions berhasil.\n";
    }
}
