<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Base Site URL
|--------------------------------------------------------------------------
|
| URL dasar ke root CodeIgniter. Biasanya berupa URL dasar Anda,
| DENGAN garis miring di akhir:
|
|	http://example.com/
|
| PERINGATAN: Anda HARUS mengatur nilai ini!
|
| Jika tidak diatur, CodeIgniter akan mencoba menebak protokol dan
| path ke instalasi Anda, tetapi karena masalah keamanan hostname akan
| diatur ke $_SERVER['SERVER_ADDR'] jika tersedia, atau localhost jika tidak.
| Mekanisme deteksi otomatis hanya ada untuk kemudahan selama
| pengembangan dan TIDAK BOLEH digunakan di produksi!
|
| Jika Anda perlu mengizinkan beberapa domain, ingat bahwa file ini tetap
| merupakan skrip PHP dan Anda dapat dengan mudah melakukannya sendiri.
|
| Untuk Program Sedekah:
| - Konfigurasi ini diatur dinamis untuk mendukung berbagai lingkungan
|   (development, staging, production) tanpa perlu mengubah file
*/

if (isset($_SERVER['HTTP_HOST'])) {
    $config['base_url'] = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
    $config['base_url'] .= "://" . $_SERVER['HTTP_HOST'];
    $config['base_url'] .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
} else {
    // Untuk CLI request
    $config['base_url'] = 'http://localhost/sed/';
}

/*
|--------------------------------------------------------------------------
| Index File
|--------------------------------------------------------------------------
|
| Biasanya ini adalah file index.php Anda, kecuali Anda telah menggantinya
| menjadi sesuatu yang lain. Jika Anda menggunakan mod_rewrite untuk
| menghapus halaman, atur variabel ini sehingga kosong.
|
| Untuk Program Sedekah:
| - Diatur kosong karena menggunakan .htaccess untuk menghapus index.php
|   dari URL, sehingga URL menjadi lebih bersih dan SEO-friendly
*/
$config['index_page'] = '';

/*
|--------------------------------------------------------------------------
| URI PROTOCOL
|--------------------------------------------------------------------------
|
| Item ini menentukan global server mana yang harus digunakan untuk mengambil
| string URI. Pengaturan default 'REQUEST_URI' berfungsi untuk sebagian besar server.
| Jika link Anda tidak berfungsi, coba salah satu opsi lain:
|
| 'REQUEST_URI'    Menggunakan $_SERVER['REQUEST_URI']
| 'QUERY_STRING'   Menggunakan $_SERVER['QUERY_STRING']
| 'PATH_INFO'      Menggunakan $_SERVER['PATH_INFO']
|
| PERINGATAN: Jika Anda mengatur ini ke 'PATH_INFO', URI akan selalu
| di-decode URL!
|
| Untuk Program Sedekah:
| - Diatur ke 'AUTO' agar CodeIgniter secara cerdas memilih protokol URI
|   yang tepat sesuai lingkungan server
*/
$config['uri_protocol']	= 'AUTO';

/*
|--------------------------------------------------------------------------
| URL suffix
|--------------------------------------------------------------------------
|
| Opsi ini memungkinkan Anda menambahkan akhiran ke semua URL yang
| dihasilkan oleh CodeIgniter.
|
| Catatan: Opsi ini diabaikan untuk permintaan CLI.
|
| Untuk Program Sedekah:
| - Tidak menggunakan URL suffix karena tidak diperlukan untuk sistem
|   jaringan matahari unlimited titik
*/
$config['url_suffix'] = '';

/*
|--------------------------------------------------------------------------
| Default Language
|--------------------------------------------------------------------------
|
| Ini menentukan kumpulan file bahasa mana yang harus digunakan. Pastikan
| ada terjemahan yang tersedia jika Anda berniat menggunakan sesuatu selain
| bahasa Inggris.
|
| Untuk Program Sedekah:
| - Menggunakan bahasa Inggris sebagai default meskipun target pasar lokal
|   karena beberapa library dan komponen inti masih berbahasa Inggris
*/
$config['language']	= 'english';

/*
|--------------------------------------------------------------------------
| Default Character Set
|--------------------------------------------------------------------------
|
| Ini menentukan set karakter yang digunakan secara default dalam berbagai metode
| yang memerlukan set karakter.
|
| Lihat http://php.net/htmlspecialchars untuk daftar set karakter yang didukung.
|
| Untuk Program Sedekah:
| - Menggunakan UTF-8 untuk mendukung berbagai karakter termasuk yang
|   digunakan dalam nama anggota dan pesan
*/
$config['charset'] = 'UTF-8';

/*
|--------------------------------------------------------------------------
| Enable/Disable System Hooks
|--------------------------------------------------------------------------
|
| Jika Anda ingin menggunakan fitur 'hooks' Anda harus mengaktifkannya dengan
| mengatur variabel ini ke TRUE (boolean). Lihat panduan pengguna untuk detail.
|
| Untuk Program Sedekah:
| - Hooks dinonaktifkan karena tidak diperlukan untuk fungsionalitas inti
|   sistem matahari unlimited titik
*/
$config['enable_hooks'] = FALSE;

/*
|--------------------------------------------------------------------------
| Class Extension Prefix
|--------------------------------------------------------------------------
|
| Item ini memungkinkan Anda mengatur prefix nama file/kelas saat memperluas
| library bawaan. Untuk informasi lebih lanjut lihat panduan pengguna:
| https://codeigniter.com/userguide3/general/core_classes.html
| https://codeigniter.com/userguide3/general/creating_libraries.html
|
| Untuk Program Sedekah:
| - Menggunakan prefix 'MY_' untuk semua class yang dikembangkan sendiri
|   seperti MY_Controller, MY_Model, dll.
*/
$config['subclass_prefix'] = 'MY_';

/*
|--------------------------------------------------------------------------
| Composer auto-loading
|--------------------------------------------------------------------------
|
| Mengaktifkan pengaturan ini akan memberi tahu CodeIgniter untuk mencari
| skrip auto-loader paket Composer di application/vendor/autoload.php.
|
| Untuk lebih lanjut tentang Composer, kunjungi http://getcomposer.org/
|
| Catatan: Ini TIDAK akan menonaktifkan atau menimpa autoloading khusus CodeIgniter
|	(application/config/autoload.php)
|
| Untuk Program Sedekah:
| - Mengaktifkan Composer autoloading untuk library pihak ketiga seperti Dompdf
*/
$config['composer_autoload'] = 'vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Allowed URL Characters
|--------------------------------------------------------------------------
|
| Ini memungkinkan Anda menentukan karakter mana yang diizinkan dalam URL Anda.
| Saat seseorang mencoba mengirim URL dengan karakter yang tidak diizinkan,
| mereka akan mendapatkan pesan peringatan.
|
| Sebagai langkah keamanan, Anda sangat disarankan untuk membatasi URL ke
| sesedikit mungkin karakter. Secara default hanya ini yang diizinkan: a-z 0-9~%.:_-
| Biarkan kosong untuk mengizinkan semua karakter -- tetapi hanya jika Anda gila.
|
| Nilai yang dikonfigurasi sebenarnya adalah ekspresi reguler grup karakter
| dan akan dieksekusi sebagai: ! preg_match('/^[<permitted_uri_chars>]+$/i
| JANGAN UBAH INI KECUALI ANDA BENAR-BENAR MEMAHAMI KONSEKUENSINYA!!
|
| Untuk Program Sedekah:
| - Karakter yang diizinkan disesuaikan untuk mendukung format ID user SED-123456
*/
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';

/*
|--------------------------------------------------------------------------
| Enable Query Strings
|--------------------------------------------------------------------------
|
| Secara default CodeIgniter menggunakan URL berbasis segmen yang ramah mesin pencari:
| example.com/who/what/where/
|
| Anda dapat secara opsional mengaktifkan URL berbasis string query standar:
| example.com?who=me&what=something&where=here
|
| Opsi: TRUE atau FALSE (boolean)
|
| Item lain memungkinkan Anda mengatur 'kata' string query yang akan
| memanggil controller dan fungsinya:
| example.com/index.php?c=controller&m=function
|
| Harap dicatat bahwa beberapa helper tidak akan berfungsi seperti yang diharapkan
| ketika fitur ini diaktifkan, karena CodeIgniter pada dasarnya dirancang untuk
| menggunakan URL berbasis segmen.
|
| Untuk Program Sedekah:
| - Query string dinonaktifkan karena sistem menggunakan routing berbasis segmen
|   yang lebih sesuai dengan struktur jaringan matahari unlimited titik
*/
$config['enable_query_strings'] = FALSE;
$config['controller_trigger'] = 'c';
$config['function_trigger'] = 'm';
$config['directory_trigger'] = 'd';

/*
|--------------------------------------------------------------------------
| Allow $_GET array
|--------------------------------------------------------------------------
|
| Secara default CodeIgniter mengaktifkan akses ke array $_GET. Jika untuk beberapa
| alasan Anda ingin menonaktifkannya, atur 'allow_get_array' ke FALSE.
|
| PERINGATAN: Fitur ini TELAH DEPRECATE dan saat ini hanya tersedia untuk
|             tujuan kompatibilitas mundur!
|
| Untuk Program Sedekah:
| - Diizinkan karena beberapa API eksternal mungkin menggunakan $_GET
*/
$config['allow_get_array'] = TRUE;

/*
|--------------------------------------------------------------------------
| Error Logging Threshold
|--------------------------------------------------------------------------
|
| Anda dapat mengaktifkan pencatatan error dengan mengatur ambang batas lebih dari nol.
| Ambang batas menentukan apa yang dicatat. Opsi ambang batas adalah:
|
|	0 = Menonaktifkan pencatatan, Pencatatan Error DIMATIKAN
|	1 = Pesan Error (termasuk error PHP)
|	2 = Pesan Debug
|	3 = Pesan Informatif
|	4 = Semua Pesan
|
| Anda juga dapat melewati array dengan tingkat ambang batas untuk menampilkan
| jenis error individu
|
| 	array(2) = Pesan Debug, tanpa Pesan Error
|
| Untuk situs yang aktif, Anda biasanya hanya mengaktifkan Error (1) untuk dicatat,
| jika tidak file log Anda akan cepat penuh.
|
| Untuk Program Sedekah:
| - Diatur ke 0 (dinonaktifkan) di produksi untuk menghindari kebocoran informasi
*/
$config['log_threshold'] = 1;  // Atur ke 1 untuk error logging di produksi

/*
|--------------------------------------------------------------------------
| Error Logging Directory Path
|--------------------------------------------------------------------------
|
| Biarkan KOSONG kecuali Anda ingin mengatur sesuatu selain direktori default
| application/logs/. Gunakan path server penuh dengan garis miring di akhir.
|
| Untuk Program Sedekah:
| - Menggunakan path default untuk menyimpan file log
*/
$config['log_path'] = APPPATH.'logs/';  // Pastikan path log diset dengan benar

/*
|--------------------------------------------------------------------------
| Log File Extension
|--------------------------------------------------------------------------
|
| Ekstensi nama file default untuk file log. Default 'php' memungkinkan
| untuk melindungi file log melalui skrip dasar, ketika disimpan
| di bawah direktori yang dapat diakses publik.
|
| Catatan: Biarkan kosong akan menggunakan default 'php'.
|
| Untuk Program Sedekah:
| - Menggunakan ekstensi default (php) untuk keamanan tambahan
*/
$config['log_file_extension'] = 'php';

/*
|--------------------------------------------------------------------------
| Log File Permissions
|--------------------------------------------------------------------------
|
| Izin sistem file yang akan diterapkan pada file log yang baru dibuat.
|
| PENTING: Ini HARUS berupa integer (tanpa tanda kutip) dan Anda HARUS menggunakan notasi integer oktal (mis. 0700, 0644, dll.)
|
| Untuk Program Sedekah:
| - Menggunakan 0644 untuk izin baca/tulis bagi pemilik, hanya baca bagi grup dan publik
*/
$config['log_file_permissions'] = 0644;

/*
|--------------------------------------------------------------------------
| Date Format for Logs
|--------------------------------------------------------------------------
|
| Setiap item yang dicatat memiliki tanggal terkait. Anda dapat menggunakan kode tanggal PHP
| untuk mengatur format tanggal Anda sendiri
|
| Untuk Program Sedekah:
| - Menggunakan format tanggal standar Indonesia (tahun-bulan-hari jam:menit:detik)
*/
$config['log_date_format'] = 'Y-m-d H:i:s';
$config['log_errors'] = TRUE;

/*
|--------------------------------------------------------------------------
| Error Views Directory Path
|--------------------------------------------------------------------------
|
| Biarkan KOSONG kecuali Anda ingin mengatur sesuatu selain direktori default
| application/views/errors/. Gunakan path server penuh dengan garis miring di akhir.
|
| Untuk Program Sedekah:
| - Menggunakan direktori error default dengan tampilan khusus untuk halaman 404
*/
$config['error_views_path'] = '';

/*
|--------------------------------------------------------------------------
| Cache Directory Path
|--------------------------------------------------------------------------
|
| Biarkan KOSONG kecuali Anda ingin mengatur sesuatu selain direktori default
| application/cache/. Gunakan path server penuh dengan garis miring di akhir.
|
| Untuk Program Sedekah:
| - Cache tidak digunakan karena sistem matahari unlimited titik membutuhkan
|   data real-time untuk struktur jaringan
*/
$config['cache_path'] = '';

/*
|--------------------------------------------------------------------------
| Cache Include Query String
|--------------------------------------------------------------------------
|
| Apakah akan mempertimbangkan string query URL saat menghasilkan
| file cache output. Opsi yang valid adalah:
|
|	FALSE      = Dinonaktifkan
|	TRUE       = Diaktifkan, mempertimbangkan semua parameter query.
|	             Harap dicatat bahwa ini dapat menghasilkan banyak file cache
|	             yang dihasilkan untuk halaman yang sama berulang kali.
|	array('q') = Diaktifkan, tetapi hanya mempertimbangkan daftar tertentu
|	             parameter query.
|
| Untuk Program Sedekah:
| - Cache query string dinonaktifkan karena tidak diperlukan untuk sistem
*/
$config['cache_query_string'] = FALSE;

/*
|--------------------------------------------------------------------------
| Encryption Key
|--------------------------------------------------------------------------
|
| Jika Anda menggunakan kelas Enkripsi, Anda harus mengatur kunci enkripsi.
| Lihat panduan pengguna untuk info lebih lanjut.
|
| https://codeigniter.com/userguide3/libraries/encryption.html
|
| Untuk Program Sedekah:
| - Menggunakan kunci enkripsi khusus untuk mengamankan data sensitif
|   seperti password dan informasi transaksi
*/
$config['encryption_key'] = 'K3n4ng@npw6901';

/*
|--------------------------------------------------------------------------
| Session Variables
|--------------------------------------------------------------------------
|
| 'sess_driver'
|
|	Driver penyimpanan yang digunakan: files, database, redis, memcached
|
| 'sess_cookie_name'
|
|	Nama cookie sesi, harus hanya berisi karakter [0-9a-z_-]
|
| 'sess_samesite'
|
|	Atribut SameSite cookie sesi: Lax (default), Strict atau None
|
| 'sess_expiration'
|
|	Jumlah DETIK yang Anda inginkan sesi berlangsung.
|	Pengaturan ke 0 (nol) berarti kedaluwarsa saat browser ditutup.
|
| 'sess_save_path'
|
|	Lokasi untuk menyimpan sesi, tergantung driver.
|
|	Untuk driver 'files', ini adalah path ke direktori yang dapat ditulis.
|	PERINGATAN: Hanya path absolut yang didukung!
|
|	Untuk driver 'database', ini adalah nama tabel.
|	Silakan baca manual untuk format dengan driver sesi lainnya.
|
|	PENTING: Anda HARUS mengatur path simpan yang valid!
|
| 'sess_match_ip'
|
|	Apakah akan mencocokkan alamat IP pengguna saat membaca data sesi.
|
|	PERINGATAN: Jika Anda menggunakan driver database, jangan lupa untuk memperbarui
|	         PRIMARY KEY tabel sesi Anda saat mengubah pengaturan ini.
|
| 'sess_time_to_update'
|
|	Berapa detik antara CI meregenerasi ID sesi.
|
| 'sess_regenerate_destroy'
|
|	Apakah akan menghancurkan data sesi yang terkait dengan ID sesi lama
|	saat meregenerasi ID sesi secara otomatis. Saat diatur ke FALSE, data
|	akan dihapus nanti oleh garbage collector.
|
| Variabel cookie sesi lainnya dibagikan dengan sisa aplikasi,
| kecuali 'cookie_prefix' dan 'cookie_httponly', yang diabaikan di sini.
|
| Untuk Program Sedekah:
| - Menggunakan penyimpanan sesi berbasis file untuk keandalan
| - Sesi berlangsung 2 jam (7200 detik) untuk keamanan tambahan
| - Path sesi disimpan di dalam aplikasi untuk isolasi yang lebih baik
*/
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'sedekah_session';
$config['sess_samesite'] = 'Lax';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = APPPATH.'sessions/';
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;

/*
|--------------------------------------------------------------------------
| Cookie Related Variables
|--------------------------------------------------------------------------
|
| 'cookie_prefix'   = Atur prefix nama cookie jika Anda perlu menghindari tabrakan
| 'cookie_domain'   = Atur ke .your-domain.com untuk cookie sepanjang situs
| 'cookie_path'     = Biasanya akan berupa garis miring ke depan
| 'cookie_secure'   = Cookie hanya akan diatur jika koneksi HTTPS aman ada.
| 'cookie_httponly' = Cookie hanya akan dapat diakses melalui HTTP(S) (tanpa javascript)
| 'cookie_samesite' = Atribut samesite cookie (Lax, Strict atau None)
|
| Catatan: Pengaturan ini (dengan pengecualian 'cookie_prefix' dan
|       'cookie_httponly') juga akan memengaruhi sesi.
|
| Untuk Program Sedekah:
| - Cookie diatur untuk path root dengan SameSite=Lax untuk kompatibilitas
|   dengan berbagai browser dan keamanan yang baik
*/
$config['cookie_prefix']	= '';
$config['cookie_domain']	= '';
$config['cookie_path']		= '/';
$config['cookie_secure']	= FALSE;
$config['cookie_httponly'] 	= FALSE;
$config['cookie_samesite'] 	= 'Lax';

/*
|--------------------------------------------------------------------------
| Standardize newlines
|--------------------------------------------------------------------------
|
| Menentukan apakah akan menstandarkan karakter baris baru dalam data input,
| artinya mengganti kemunculan \r\n, \r, \n dengan nilai PHP_EOL.
|
| PERINGATAN: Fitur ini TELAH DEPRECATE dan saat ini hanya tersedia untuk
|          tujuan kompatibilitas mundur!
|
| Untuk Program Sedekah:
| - Dinonaktifkan karena tidak diperlukan untuk sistem
*/
$config['standardize_newlines'] = FALSE;

/*
|--------------------------------------------------------------------------
| Global XSS Filtering
|--------------------------------------------------------------------------
|
| Menentukan apakah filter XSS selalu aktif ketika data GET, POST atau
| COOKIE ditemukan
|
| PERINGATAN: Fitur ini TELAH DEPRECATE dan saat ini hanya tersedia untuk
|          tujuan kompatibilitas mundur!
|
| Untuk Program Sedekah:
| - Dinonaktifkan karena validasi lebih spesifik dilakukan di controller
|   untuk mencegah false positive pada input ID user (SED-123456)
*/
$config['global_xss_filtering'] = FALSE;

/*
|--------------------------------------------------------------------------
| Cross Site Request Forgery
|--------------------------------------------------------------------------
| Mengaktifkan token cookie CSRF. Saat diatur ke TRUE, token akan diperiksa
| pada formulir yang dikirimkan. Jika Anda menerima data pengguna, sangat
| disarankan untuk mengaktifkan perlindungan CSRF.
|
| 'csrf_token_name' = Nama token
| 'csrf_cookie_name' = Nama cookie
| 'csrf_expire' = Jumlah detik token harus kedaluwarsa.
| 'csrf_regenerate' = Regenerasi token pada setiap pengiriman
| 'csrf_exclude_uris' = Array URI yang mengabaikan pemeriksaan CSRF
|
| Untuk Program Sedekah:
| - CSRF diaktifkan untuk keamanan tambahan terhadap serangan CSRF
| - Registrasi anggota dikecualikan dari pemeriksaan CSRF untuk kompatibilitas
*/
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'csrf_test_name';
$config['csrf_cookie_name'] = 'csrf_cookie_name';
$config['csrf_expire'] = 7200;
$config['csrf_regenerate'] = TRUE;
$config['csrf_exclude_uris'] = ['member/process-registration'];

/*
|--------------------------------------------------------------------------
| Output Compression
|--------------------------------------------------------------------------
|
| Mengaktifkan kompresi output Gzip untuk memuat halaman lebih cepat. Saat diaktifkan,
| kelas output akan menguji apakah server Anda mendukung Gzip.
| Namun, meskipun demikian, tidak semua browser mendukung kompresi
| jadi aktifkan hanya jika Anda cukup yakin pengunjung Anda dapat menanganinya.
|
| Hanya digunakan jika zlib.output_compression dimatikan di php.ini Anda.
| Mohon jangan menggunakannya bersama dengan kompresi output tingkat httpd.
|
| SANGAT PENTING: Jika Anda mendapatkan halaman kosong saat kompresi diaktifkan itu
| berarti Anda secara prematur mengeluarkan sesuatu ke browser Anda. Itu bisa
| bahkan berupa baris spasi putih di akhir salah satu skrip Anda. Untuk
| kompresi bekerja, tidak ada yang boleh dikirim sebelum buffer output dipanggil
| oleh kelas output. Jangan 'echo' nilai apa pun dengan kompresi diaktifkan.
|
| Untuk Program Sedekah:
| - Kompresi output dinonaktifkan karena tidak memberikan manfaat signifikan
|   untuk aplikasi berbasis API dan data real-time
*/
$config['compress_output'] = FALSE;

/*
|--------------------------------------------------------------------------
| Master Time Reference
|--------------------------------------------------------------------------
|
| Opsi adalah 'local' atau zona waktu yang didukung PHP mana pun. Preferensi ini memberi tahu
| sistem apakah akan menggunakan waktu lokal server Anda sebagai referensi 'now'
| utama, atau mengubahnya ke zona waktu yang dikonfigurasi. Lihat halaman 'date
| helper' di panduan pengguna untuk informasi tentang penanganan tanggal.
|
| Untuk Program Sedekah:
| - Menggunakan zona waktu Asia/Jakarta untuk sesuai dengan lokasi target pasar
|   dan memastikan semua pencatatan waktu konsisten
*/
$config['time_reference'] = 'Asia/Jakarta';

/*
|--------------------------------------------------------------------------
| Rewrite PHP Short Tags
|--------------------------------------------------------------------------
|
| Jika instalasi PHP Anda tidak memiliki dukungan tag pendek yang diaktifkan,
| CI dapat menulis ulang tag secara on-the-fly, memungkinkan Anda untuk
| menggunakan sintaks tersebut di file tampilan Anda. Opsi adalah TRUE atau FALSE (boolean)
|
| Catatan: Anda perlu memiliki eval() diaktifkan agar ini berfungsi.
|
| Untuk Program Sedekah:
| - Dinonaktifkan karena tidak menggunakan short tag PHP
*/
$config['rewrite_short_tags'] = FALSE;

/*
|--------------------------------------------------------------------------
| Reverse Proxy IPs
|--------------------------------------------------------------------------
|
| Jika server Anda berada di belakang reverse proxy, Anda harus mendaftarkan
| alamat IP proxy yang harus dipercaya oleh CodeIgniter untuk header seperti
| HTTP_X_FORWARDED_FOR dan HTTP_CLIENT_IP untuk mengidentifikasi dengan benar
| alamat IP pengunjung.
|
| Anda dapat menggunakan array atau daftar alamat proxy yang dipisahkan koma,
| serta menentukan seluruh subnet. Berikut beberapa contoh:
|
| Dipisahkan koma:	'10.0.1.200,192.168.5.0/24'
| Array:		array('10.0.1.200', '192.168.5.0/24')
|
| Untuk Program Sedekah:
| - Tidak menggunakan reverse proxy sehingga dikosongkan
*/
$config['proxy_ips'] = '';
