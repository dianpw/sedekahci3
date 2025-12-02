<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seeder_Products {

    public function run() {
        // Dapatkan instance CodeIgniter
        $CI =& get_instance();
        
        // Load database
        $CI->load->database();
        
        // Data produk digital
        $products = [
            [
                'id_product' => 'PROD-001',
                'product_name' => 'Panduan Pendaftaran',
                'product_description' => 'Ebook panduan lengkap cara mendaftarkan member baru ke sistem Program Sedekah',
                'file_path' => 'products/guide_registration.pdf',
                'file_type' => 'pdf',
                'file_size' => 2500000, // 2.5MB
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
            ],
            [
                'id_product' => 'PROD-002',
                'product_name' => 'Video Tutorial',
                'product_description' => 'Video tutorial penggunaan sistem Program Sedekah',
                'file_path' => 'products/tutorial.mp4',
                'file_type' => 'video',
                'file_size' => 15000000, // 15MB
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id_product' => 'PROD-003',
                'product_name' => 'Strategi Pemasaran',
                'product_description' => 'Ebook strategi pemasaran efektif untuk pertumbuhan jaringan',
                'file_path' => 'products/marketing_strategy.pdf',
                'file_type' => 'pdf',
                'file_size' => 3200000, // 3.2MB
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 days'))
            ],
            [
                'id_product' => 'PROD-004',
                'product_name' => 'Manual Komisi',
                'product_description' => 'Panduan tentang sistem komisi harian dan penarikan bonus',
                'file_path' => 'products/commission_manual.pdf',
                'file_type' => 'pdf',
                'file_size' => 1800000, // 1.8MB
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-7 days'))
            ],
            [
                'id_product' => 'PROD-005',
                'product_name' => 'Sistem Matahari',
                'product_description' => 'Penjelasan sistem matahari unlimited titik dalam Program Sedekah',
                'file_path' => 'products/sun_system.pdf',
                'file_type' => 'pdf',
                'file_size' => 2200000, // 2.2MB
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-6 days'))
            ]
        ];
        
        // Mulai transaksi database
        $CI->db->trans_start();
        
        foreach ($products as $product) {
            // Cek apakah produk sudah ada
            $existing = $CI->db->get_where('products', ['id_product' => $product['id_product']])->row();
            
            if (!$existing) {
                // Insert produk baru
                $CI->db->insert('products', $product);
            } else {
                // Update produk jika sudah ada
                $CI->db->where('id_product', $product['id_product']);
                $CI->db->update('products', [
                    'product_name' => $product['product_name'],
                    'product_description' => $product['product_description'],
                    'file_path' => $product['file_path'],
                    'file_type' => $product['file_type'],
                    'file_size' => $product['file_size'],
                    'is_active' => $product['is_active'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
        
        $CI->db->trans_complete();
        
        if ($CI->db->trans_status() === FALSE) {
            $error = $CI->db->error();
            show_error('Seeder products gagal: ' . $error['message']);
        }
        
        echo "Seeder products berhasil.\n";
    }
}
