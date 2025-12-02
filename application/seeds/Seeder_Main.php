<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder_Main
 * 
 * Seeder utama untuk sistem Program Sedekah
 * 
 * Menjalankan semua seeder dalam urutan yang benar sesuai dependensi
 */
class Seeder_Main {

    public function run() {
        echo "Memulai seeding data...\n";
        
        // Seeder yang tidak memiliki dependensi
        $this->call('Seeder_Users');
        
        // Seeder yang bergantung pada data user
        $this->call('Seeder_Products');
        $this->call('Seeder_MarketingPins');
        $this->call('Seeder_Network');
        
        // Seeder yang bergantung pada data jaringan
        $this->call('Seeder_Transactions');
        $this->call('Seeder_Commissions');
        $this->call('Seeder_PinTransactions');
        $this->call('Seeder_Logs');
        
        echo "Seeding data selesai.\n";
    }
    
    /**
     * Panggil seeder lain
     * 
     * @param string $seeder_name Nama seeder yang akan dipanggil
     */
    public function call($seeder_name) {
        $seeder_file = APPPATH . 'seeds/' . $seeder_name . '.php';
        
        if (!file_exists($seeder_file)) {
            throw new Exception("File seeder {$seeder_file} tidak ditemukan");
        }
        
        require_once($seeder_file);
        
        if (!class_exists($seeder_name)) {
            throw new Exception("Class {$seeder_name} tidak ditemukan di file {$seeder_file}");
        }
        
        $seeder = new $seeder_name();
        
        if (!method_exists($seeder, 'run')) {
            throw new Exception("Method run() tidak ditemukan di class {$seeder_name}");
        }
        
        echo "Menjalankan {$seeder_name}...\n";
        $seeder->run();
        echo "Seeder {$seeder_name} berhasil dijalankan\n";
    }
}
