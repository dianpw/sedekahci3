<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class Seeder
 * 
 * Library untuk mengelola proses seeding data
 * 
 * Digunakan untuk mengisi data awal ke dalam database
 * sesuai dengan struktur sistem Program Sedekah
 */
class Seeder {

    protected $CI;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
    }

    /**
     * Method untuk menjalankan seeder
     * 
     * Harus diimplementasikan oleh class turunan
     */
    public function run() {
        // Method abstract - harus diimplementasikan di child class
        throw new Exception('Method run() harus diimplementasikan di child class');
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

        $seeder->run();
    }
}
