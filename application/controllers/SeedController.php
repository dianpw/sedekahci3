<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller untuk menjalankan seeder data
 * 
 * Hanya bisa diakses melalui CLI atau dengan token khusus
 */
class SeedController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Hanya bisa diakses melalui CLI atau dengan token
        if (!$this->input->is_cli_request() && $this->input->get('token') !== 'RAHASIA_SEEDER') {
            show_error('Akses ditolak. Seeder hanya bisa diakses melalui CLI atau dengan token yang valid.', 403);
        }
        
        // Load library seeder
        $this->load->library('seeder');
    }
    
    /**
     * Menampilkan bantuan penggunaan seeder
     */
    public function index() {
        echo "Perintah CLI untuk menjalankan seeder:\n";
        echo "php index.php seed run [Seeder_Name]\n";
        echo "Contoh:\n";
        echo "  php index.php seed run Seeder_Users\n";
        echo "  php index.php seed run Seeder_Network\n";
        echo "  php index.php seed run Seeder_Commissions\n";
        echo "  php index.php seed main\n";
        echo "\nUntuk akses dengan token:\n";
        echo "curl -s 'http://sed.test/seed/run/Seeder_Users?token=RAHASIA_SEEDER'\n";
    }
    
    /**
     * Jalankan seeder tertentu
     * 
     * @param string $seeder_name Nama seeder yang akan dijalankan
     */
    public function run($seeder_name = '') {
        if (empty($seeder_name)) {
            echo "Error: Nama seeder tidak boleh kosong\n";
            echo "Contoh: php index.php seed run Seeder_Users\n";
            exit(1);
        }
        
        // Validasi nama seeder
        if (!preg_match('/^[A-Za-z0-9_]+$/', $seeder_name)) {
            echo "Error: Nama seeder tidak valid\n";
            exit(1);
        }
        
        // Jalankan seeder
        $seeder_file = APPPATH . 'seeds/' . $seeder_name . '.php';
        
        if (!file_exists($seeder_file)) {
            echo "Error: File seeder {$seeder_file} tidak ditemukan\n";
            exit(1);
        }
        
        require_once($seeder_file);
        
        if (!class_exists($seeder_name)) {
            echo "Error: Class {$seeder_name} tidak ditemukan di file {$seeder_file}\n";
            exit(1);
        }
        
        $seeder = new $seeder_name();
        
        if (!method_exists($seeder, 'run')) {
            echo "Error: Method run() tidak ditemukan di class {$seeder_name}\n";
            exit(1);
        }
        
        try {
            $seeder->run();
            echo "Seeder {$seeder_name} berhasil dijalankan\n";
        } catch (Exception $e) {
            echo "Error saat menjalankan seeder {$seeder_name}: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    
    /**
     * Jalankan semua seeder utama
     */
    public function main() {
        $seeders = [
            'Seeder_Users',
            'Seeder_Products',
            'Seeder_MarketingPins',
            'Seeder_Network',
            'Seeder_Transactions',
            'Seeder_Commissions',
            'Seeder_PinTransactions',
            'Seeder_Logs'
        ];
        
        echo "Menjalankan seeder utama...\n";
        
        foreach ($seeders as $seeder) {
            echo "Menjalankan {$seeder}...\n";
            $this->run($seeder);
        }
        
        echo "Semua seeder utama telah dijalankan\n";
    }
}
