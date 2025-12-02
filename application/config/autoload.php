<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------------
| File ini menentukan sistem atau komponen yang akan dimuat secara otomatis
| pada setiap permintaan. Tujuannya adalah untuk mempermudah pengembangan
| dengan memuat komponen yang sering digunakan tanpa perlu memuatnya
| secara manual di setiap controller.
|
| CodeIgniter dirancang ringan dengan hanya memuat sumber daya minimal.
| Misalnya, koneksi database tidak diaktifkan secara otomatis karena
| tidak diasumsikan bahwa semua aplikasi akan menggunakannya.
|
| -------------------------------------------------------------------------
| INSTRUKSI
| -------------------------------------------------------------------------
|
| Berikut komponen yang dapat dimuat otomatis:
|
| 1. Packages      - Pustaka pihak ketiga yang disimpan dalam direktori tertentu
| 2. Libraries     - Kelas-kelas inti framework atau aplikasi
| 3. Drivers       - Kelas dengan opsi driver yang dapat dipertukarkan
| 4. Helper files  - File bantuan yang berisi fungsi-fungsi umum
| 5. Custom config - File konfigurasi khusus yang dibuat sendiri
| 6. Language files- File bahasa untuk internasionalisasi
| 7. Models        - Model database untuk mengakses data
|
| Keterangan: 
| - Untuk mengaktifkan komponen, tambahkan ke array yang sesuai
| - Untuk komponen yang tidak digunakan, biarkan kosong atau beri komentar
| - Penambahan komponen yang tidak diperlukan dapat memperlambat aplikasi
*/

/*
| -------------------------------------------------------------------------
| AUTO-LOAD PACKAGES
| -------------------------------------------------------------------------
| Digunakan untuk memuat pustaka pihak ketiga (third-party) yang disimpan
| dalam direktori khusus. Package akan tersedia di seluruh aplikasi tanpa
| perlu menggunakan require/include secara manual.
|
| Contoh:
| $autoload['packages'] = array(APPPATH.'third_party', '/usr/local/shared');
|
| Untuk Program Sedekah:
| - Dompdf: Digunakan untuk menghasilkan laporan dalam format PDF
*/
$autoload['packages'] = array(
    APPPATH.'third_party/dompdf'  // Library untuk generate PDF
);

/*
| -------------------------------------------------------------------------
| AUTO-LOAD LIBRARIES
| -------------------------------------------------------------------------
| Digunakan untuk memuat library inti CodeIgniter atau library kustom.
| Library yang sering digunakan:
| - database: Untuk koneksi dan query database
| - session: Untuk manajemen sesi pengguna
| - form_validation: Validasi formulir
| - email: Mengirim email
|
| Untuk Program Sedekah:
| - Semua library ini diperlukan untuk fungsionalitas utama sistem
*/
$autoload['libraries'] = array(
    'database',        // Library database untuk akses ke MySQL
    'session',         // Library session untuk manajemen login
    'form_validation', // Library validasi formulir
    'email',            // Library pengiriman email
	'seeder'
);

/*
| -------------------------------------------------------------------------
| AUTO-LOAD DRIVERS
| -------------------------------------------------------------------------
| Drivers adalah library khusus yang memiliki beberapa opsi driver yang
| dapat dipertukarkan (misal: cache dengan opsi file, memcached, atau redis).
|
| Contoh:
| $autoload['drivers'] = array('cache');
|
| Untuk Program Sedekah:
| - Saat ini tidak menggunakan drivers khusus
*/
$autoload['drivers'] = array();

/*
| -------------------------------------------------------------------------
| AUTO-LOAD HELPER FILES
| -------------------------------------------------------------------------
| Helper berisi fungsi-fungsi umum yang dapat dipanggil di mana saja.
| Helper yang sering digunakan:
| - url: Fungsi terkait URL dan routing
| - form: Fungsi untuk membuat formulir
| - security: Fungsi keamanan seperti XSS filtering
| - file: Fungsi untuk manipulasi file
|
| Untuk Program Sedekah:
| - Semua helper ini diperlukan untuk fungsionalitas utama sistem
*/
$autoload['helper'] = array(
    'url',     // Helper URL untuk link dan redirect
    'form',    // Helper formulir untuk membuat input dan validasi
    'security',// Helper keamanan untuk XSS filtering dan sanitasi
    'file'     // Helper file untuk manipulasi file
	
);

/*
| -------------------------------------------------------------------------
| AUTO-LOAD CUSTOM CONFIG FILES
| -------------------------------------------------------------------------
| Digunakan untuk memuat file konfigurasi khusus yang dibuat sendiri.
| File konfigurasi kustom disimpan di application/config/.
|
| Contoh:
| $autoload['config'] = array('config1', 'config2');
|
| Untuk Program Sedekah:
| - Saat ini tidak menggunakan konfigurasi kustom tambahan
*/
$autoload['config'] = array();

/*
| -------------------------------------------------------------------------
| AUTO-LOAD LANGUAGE FILES
| -------------------------------------------------------------------------
| Digunakan untuk memuat file bahasa untuk mendukung multi-bahasa.
| Nama file bahasa tidak termasuk akhiran "_lang.php".
|
| Contoh:
| $autoload['language'] = array('english', 'indonesian');
|
| Untuk Program Sedekah:
| - Saat ini hanya menggunakan bahasa Indonesia
| - File bahasa disimpan di application/language/indonesian/
*/
$autoload['language'] = array();

/*
| -------------------------------------------------------------------------
| AUTO-LOAD MODELS
| -------------------------------------------------------------------------
| Digunakan untuk memuat model database secara otomatis.
| Model berisi logika akses data dan interaksi dengan database.
|
| Contoh:
| $autoload['model'] = array('User_model', 'Product_model');
|
| Untuk Program Sedekah:
| - Saat ini model dimuat secara manual di controller sesuai kebutuhan
| - Hal ini untuk menjaga performa aplikasi
*/
$autoload['model'] = array();
