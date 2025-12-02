<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class ProductModel
 * 
 * Model untuk mengelola produk digital dalam Program Sedekah.
 * 
 * Sesuai dengan ERD dan DFD terbaru, ProductModel mengelola:
 * - Produk digital yang diberikan kepada member baru
 * - Produk untuk PIN Normal (dapat diakses semua member)
 * - Produk untuk PIN Marketing (dapat diakses semua member)
 * - Struktur produk sesuai dengan sistem matahari unlimited titik
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Setiap member baru (PIN Normal/Marketing) mendapatkan akses ke semua produk digital
 * - Produk berupa materi edukasi, panduan pemasaran, dan konten eksklusif
 * - Tidak ada pembelian produk dengan poin - semua produk diberikan gratis saat pendaftaran
 * - Produk digital merupakan bagian integral dari sistem edukasi jaringan
 * 
 * Alur akses produk sesuai DFD terbaru:
 * 1. Admin mengupload/mengelola produk digital
 * 2. Member baru otomatis mendapatkan akses ke semua produk saat pendaftaran
 * 3. Member dapat mengakses produk melalui dashboard
 * 4. Tidak ada proses pembelian/transfer poin untuk produk
 */
class ProductModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Mendapatkan daftar semua produk yang tersedia
     * 
     * Digunakan untuk:
     * - Menampilkan katalog produk di dashboard admin
     * - Memberikan akses ke semua produk saat pendaftaran member baru
     * - Admin mengelola daftar produk digital
     * 
     * Produk diurutkan dari yang terbaru ke terlama
     * 
     * Sesuai ERD terbaru, tabel products memiliki struktur:
     * - id_product (PK): Identifier unik produk
     * - product_name: Nama produk
     * - product_description: Deskripsi produk
     * - file_path: Path file di server
     * - file_type: Tipe file (video/pdf)
     * - is_active: Status aktif/nonaktif
     * - created_at: Tanggal pembuatan
     * - updated_at: Tanggal pembaruan
     * 
     * @return array Array data semua produk yang aktif
     */
    public function get_all_products() {
        $this->db->where('is_active', 1); // Hanya produk aktif
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('products');
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan daftar produk yang dimiliki oleh user
     * 
     * Digunakan untuk:
     * - Menampilkan produk yang bisa diakses oleh member di dashboard
     * - Memeriksa akses produk sebelum memberikan izin download
     * - Menampilkan daftar produk dengan status akses
     * 
     * Data mencakup:
     * - Informasi lengkap produk (nama, deskripsi, tipe file)
     * - Tanggal akses diberikan
     * - Status akses (aktif/tidak)
     * 
     * @param string $user_id ID pengguna yang akan dicari produknya
     * @return array Array data produk yang dimiliki user dengan informasi akses
     */
    public function get_user_products($user_id) {
        $this->db->select('p.*, up.access_granted_at, up.access_status');
        $this->db->from('products p');
        $this->db->join('user_products up', 'p.id_product = up.id_product');
        $this->db->where('up.id_user', $user_id);
        $this->db->where('p.is_active', 1); // Hanya produk aktif
        $this->db->order_by('up.access_granted_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Memberikan akses produk ke user
     * 
     * Sesuai dengan DFD terbaru dan sistem matahari unlimited titik:
     * - Semua member baru otomatis mendapatkan akses ke semua produk digital
     * - Tidak ada proses pembelian produk dengan poin
     * - Akses diberikan secara otomatis saat pendaftaran berhasil
     * - Akses berlaku seumur hidup (tidak ada masa kadaluarsa)
     * 
     * Proses ini dijalankan secara otomatis setelah:
     * 1. Pendaftaran member baru dengan PIN Normal berhasil
     * 2. Pendaftaran member baru dengan PIN Marketing berhasil
     * 
     * Menggunakan transaksi database untuk memastikan konsistensi data
     * 
     * @param string $user_id ID pengguna yang akan diberi akses
     * @param array $product_ids Array ID produk yang akan diberikan akses
     * @return bool True jika berhasil, false jika gagal
     */
    public function grant_product_access($user_id, $product_ids) {
        $this->db->trans_start();
        
        try {
            foreach ($product_ids as $product_id) {
                // Periksa apakah akses sudah ada sebelumnya
                $existing_access = $this->db->get_where('user_products', [
                    'id_user' => $user_id,
                    'id_product' => $product_id
                ])->row_array();
                
                if (!$existing_access) {
                    $this->db->insert('user_products', [
                        'id_user_product' => 'up_' . bin2hex(random_bytes(8)), // ID lebih pendek sesuai ERD
                        'id_user' => $user_id,
                        'id_product' => $product_id,
                        'access_granted_at' => date('Y-m-d H:i:s'),
                        'access_status' => 'active',
                        'access_expired_at' => NULL // Akses seumur hidup
                    ]);
                }
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal memberikan akses produk');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error grant_product_access: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mengupload produk digital baru oleh admin
     * 
     * Digunakan oleh admin untuk:
     * - Menambahkan materi edukasi baru untuk member
     * - Mengupload panduan pemasaran terbaru
     * - Menyediakan konten eksklusif untuk perkembangan jaringan
     * 
     * Proses upload:
     * 1. Simpan file ke direktori server
     * 2. Catat metadata produk di database
     * 3. Produk otomatis tersedia untuk semua member baru
     * 
     * @param array $data Data produk yang akan diupload
     * @param array $file File yang diupload (dari $_FILES)
     * @return string|bool ID produk jika berhasil, false jika gagal
     */
    public function upload_product($data, $file) {
        $this->db->trans_start();
        
        try {
            // Validasi file
            $allowed_types = ['pdf', 'mp4', 'mov', 'avi', 'zip'];
            $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            
            if (!in_array(strtolower($file_ext), $allowed_types)) {
                throw new Exception('Tipe file tidak diizinkan. Hanya PDF, Video, dan ZIP yang diperbolehkan.');
            }
            
            // Buat nama file unik
            $file_name = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
            $upload_path = './uploads/products/';
            
            // Pastikan direktori ada
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            
            // Pindahkan file
            if (!move_uploaded_file($file['tmp_name'], $upload_path . $file_name)) {
                throw new Exception('Gagal mengupload file');
            }
            
            // Simpan data produk
            $product_data = [
                'id_product' => 'prod_' . bin2hex(random_bytes(8)),
                'product_name' => $data['product_name'],
                'product_description' => $data['product_description'],
                'file_path' => $upload_path . $file_name,
                'file_type' => $this->get_file_type($file_ext),
                'file_size' => $file['size'],
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('products', $product_data);
            $product_id = $this->db->insert_id();
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                // Hapus file jika transaksi gagal
                @unlink($upload_path . $file_name);
                throw new Exception('Gagal menyimpan data produk');
            }
            
            return $product_id;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error upload_product: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Menentukan tipe file berdasarkan ekstensi
     * 
     * Digunakan untuk kategorisasi produk:
     * - document: PDF dan dokumen lainnya
     * - video: File video (MP4, MOV, AVI)
     * - archive: File terkompresi (ZIP)
     * 
     * @param string $file_ext Ekstensi file
     * @return string Tipe file yang sesuai
     */
    private function get_file_type($file_ext) {
        $file_ext = strtolower($file_ext);
        
        if (in_array($file_ext, ['pdf', 'doc', 'docx'])) {
            return 'document';
        } elseif (in_array($file_ext, ['mp4', 'mov', 'avi', 'mkv'])) {
            return 'video';
        } elseif ($file_ext === 'zip') {
            return 'archive';
        }
        
        return 'other';
    }
    
    /**
     * Menghapus produk digital
     * 
     * Digunakan oleh admin untuk:
     * - Menonaktifkan produk yang tidak relevan
     * - Menghapus produk yang bermasalah
     * - Memperbarui produk dengan versi baru
     * 
     * Proses penghapusan:
     * 1. Ubah status produk menjadi nonaktif (soft delete)
     * 2. Tidak menghapus file fisik untuk alasan backup
     * 3. Member lama tetap bisa mengakses produk yang sudah dinonaktifkan
     * 
     * @param string $product_id ID produk yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete_product($product_id) {
        $this->db->trans_start();
        
        try {
            // Nonaktifkan produk (soft delete)
            $this->db->set('is_active', 0);
            $this->db->set('updated_at', date('Y-m-d H:i:s'));
            $this->db->where('id_product', $product_id);
            $this->db->update('products');
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menonaktifkan produk');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error delete_product: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mendapatkan produk berdasarkan ID
     * 
     * Digunakan untuk:
     * - Menampilkan detail produk di halaman download
     * - Memeriksa keberadaan produk sebelum memberikan akses
     * - Admin mengelola produk tertentu
     * 
     * @param string $product_id ID produk yang dicari
     * @return array|bool Data produk jika ditemukan, false jika tidak
     */
    public function get_product_by_id($product_id) {
        $this->db->where('id_product', $product_id);
        $this->db->where('is_active', 1);
        $query = $this->db->get('products');
        
        if ($query->num_rows() == 1) {
            return $query->row_array();
        }
        
        return false;
    }
    
    /**
     * Memeriksa akses produk untuk user
     * 
     * Digunakan untuk:
     * - Memvalidasi akses sebelum memberikan izin download
     * - Menampilkan status akses di dashboard member
     * - Memastikan keamanan akses produk digital
     * 
     * @param string $user_id ID user
     * @param string $product_id ID produk
     * @return bool True jika user memiliki akses, false jika tidak
     */
    public function check_product_access($user_id, $product_id) {
        $this->db->where('id_user', $user_id);
        $this->db->where('id_product', $product_id);
        $this->db->where('access_status', 'active');
        $query = $this->db->get('user_products');
        
        return $query->num_rows() > 0;
    }
}
