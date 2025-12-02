<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class CronController
 * 
 * Controller untuk menjalankan tugas cron job dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola proses otomatis yang berjalan secara berkala
 * - Menghitung dan memproses komisi harian sesuai struktur jaringan 4 level
 * - Mengelola masa berlaku PIN Normal dan PIN Marketing
 * - Memproses pembayaran komisi harian ke akun Dana member
 * - Menjaga integritas sistem struktur matahari unlimited titik
 * 
 * Proses cron job sangat penting karena:
 * - Pembayaran komisi harian harus diproses otomatis setiap hari
 * - PIN Marketing memiliki masa berlaku terbatas (default 7 hari)
 * - Minimal penarikan komisi adalah Rp 50.000
 * - Transparansi sistem komisi membangun kepercayaan anggota
 * 
 * Struktur komisi harian dalam Program Sedekah (sistem matahari):
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * -------------------------------------------
 * Total Potensial Penghasilan Harian: Rp 455.000
 */
class CronController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Hanya bisa diakses dari command line (CLI) atau dengan token khusus
        // Untuk mencegah akses tidak sah ke fungsi cron job yang kritis
        if (!$this->input->is_cli_request() && $this->input->get('token') != CRON_TOKEN) {
            show_error('Akses ditolak. Cron job hanya bisa diakses melalui CLI atau dengan token yang valid', 403);
        }
        
        // Muat semua model yang diperlukan untuk cron job sesuai ERD terbaru
        $this->load->model('CommissionModel');
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
        $this->load->model('TransactionModel');
        $this->load->model('UserModel');
        $this->load->model('LogModel');
    }
    
    /**
     * Memproses pembayaran komisi harian ke anggota
     * 
     * Proses pembayaran komisi harian meliputi:
     * 1. Mencari anggota dengan komisi pending >= Rp 50.000
     * 2. Membagi komisi berdasarkan struktur jaringan matahari (Level 1-4)
     * 3. Memproses transaksi penarikan melalui akun Dana
     * 4. Mengupdate status komisi menjadi 'paid'
     * 5. Mencatat histori pembayaran di database
     * 
     * Proses ini dijalankan setiap hari untuk memastikan:
     * - Anggota menerima pembayaran tepat waktu
     * - Transparansi sistem komisi harian
     * - Kepercayaan anggota terhadap Program Sedekah
     * 
     * Contoh penjadwalan di crontab:
     * 0 0 * * * /usr/bin/php /path/to/index.php cron process_daily_commissions --token=CRON_TOKEN
     */
    public function process_daily_commissions() {
        try {
            // Proses pembayaran komisi harian
            $processed = $this->CommissionModel->process_daily_commissions();
            
            // Log aktivitas pembayaran komisi
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'daily_commission',
                'description' => "Berhasil memproses {$processed} penarikan komisi harian",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            echo "Berhasil memproses {$processed} penarikan komisi\n";
            
        } catch (Exception $e) {
            // Log error jika terjadi masalah
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'daily_commission_error',
                'description' => 'Error pada proses pembayaran komisi harian: ' . $e->getMessage(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            log_message('error', 'Cron job error (process_daily_commissions): ' . $e->getMessage());
            echo "Error: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    
    /**
     * Memeriksa dan mereset PIN Marketing yang sudah kadaluarsa
     * 
     * Dalam sistem Program Sedekah:
     * - PIN Marketing memiliki masa berlaku terbatas (default 7 hari)
     * - PIN Marketing yang kadaluarsa harus dinonaktifkan otomatis
     * - Proses ini memastikan hanya PIN aktif yang bisa digunakan
     * 
     * Proses ini dijalankan setiap hari untuk:
     * - Mengidentifikasi PIN Marketing yang melebihi masa berlaku
     * - Mengupdate status PIN menjadi 'inactive'
     * - Mencatat histori perubahan status PIN
     * - Mencegah penggunaan PIN kadaluarsa oleh member
     * 
     * Contoh penjadwalan di crontab:
     * 0 1 * * * /usr/bin/php /path/to/index.php cron check_marketing_pins_expiry --token=CRON_TOKEN
     */
    public function check_marketing_pins_expiry() {
        try {
            // Hanya bisa diakses melalui CLI atau dengan token khusus
            if (!$this->input->is_cli_request() && $this->input->get('token') != CRON_TOKEN) {
                show_error('Akses ditolak. Cron job hanya bisa diakses melalui CLI atau dengan token yang valid', 403);
            }
            
            // Cek dan batalkan PIN Marketing yang sudah kadaluarsa
            $expired_count = $this->MarketingPinModel->deactivate_expired_pins();
            
            // Log aktivitas pengecekan PIN kadaluarsa
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'check_pins_expiry',
                'description' => "Berhasil menonaktifkan {$expired_count} PIN Marketing yang kadaluarsa",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            echo "Berhasil menonaktifkan {$expired_count} PIN Marketing yang kadaluarsa\n";
            
        } catch (Exception $e) {
            // Log error jika terjadi masalah
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'check_pins_expiry_error',
                'description' => 'Error pada proses pengecekan PIN kadaluarsa: ' . $e->getMessage(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            log_message('error', 'Cron job error (check_marketing_pins_expiry): ' . $e->getMessage());
            echo "Error: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    
    /**
     * Memeriksa dan mereset PIN Normal yang tidak digunakan dalam periode tertentu
     * 
     * Dalam sistem Program Sedekah:
     * - PIN Normal yang tidak digunakan dalam waktu lama (misal 30 hari) 
     *   dapat dikembalikan ke admin untuk digunakan kembali
     * - Proses ini mencegah penumpukan PIN yang tidak terpakai
     * - Membantu optimasi pengelolaan stok PIN oleh admin
     * 
     * Proses ini dijalankan setiap minggu untuk:
     * - Mengidentifikasi PIN Normal yang tidak digunakan dalam periode tertentu
     * - Mengembalikan PIN tersebut ke admin system
     * - Mencatat histori pengembalian PIN
     * 
     * Contoh penjadwalan di crontab:
     * 0 2 * * 0 /usr/bin/php /path/to/index.php cron reclaim_unused_pins --token=CRON_TOKEN
     */
    public function reclaim_unused_pins() {
        try {
            // Hanya bisa diakses melalui CLI atau dengan token khusus
            if (!$this->input->is_cli_request() && $this->input->get('token') != CRON_TOKEN) {
                show_error('Akses ditolak. Cron job hanya bisa diakses melalui CLI atau dengan token yang valid', 403);
            }
            
            // Atur masa tenggang (dalam hari) sebelum PIN dianggap tidak terpakai
            $grace_period_days = 30;
            
            // Reclaim PIN Normal yang tidak digunakan
            $reclaimed_count = $this->NormalPinModel->reclaim_unused_pins($grace_period_days);
            
            // Log aktivitas reclaim PIN
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'reclaim_pins',
                'description' => "Berhasil mengembalikan {$reclaimed_count} PIN Normal yang tidak digunakan dalam {$grace_period_days} hari",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            echo "Berhasil mengembalikan {$reclaimed_count} PIN Normal yang tidak digunakan\n";
            
        } catch (Exception $e) {
            // Log error jika terjadi masalah
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'reclaim_pins_error',
                'description' => 'Error pada proses reclaim PIN: ' . $e->getMessage(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            log_message('error', 'Cron job error (reclaim_unused_pins): ' . $e->getMessage());
            echo "Error: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    
    /**
     * Menghasilkan laporan harian sistem untuk admin
     * 
     * Proses pembuatan laporan harian meliputi:
     * 1. Menghitung total pendaftaran baru hari ini
     * 2. Menghitung total komisi yang dibayarkan
     * 3. Menghitung total admin fee yang diterima
     * 4. Menghitung pertumbuhan struktur jaringan per level
     * 5. Menghitung penggunaan PIN Normal dan PIN Marketing
     * 6. Mengirim laporan ke email admin
     * 
     * Proses ini dijalankan setiap hari untuk:
     * - Memantau kesehatan sistem Program Sedekah
     * - Memberikan data analisis untuk pengambilan keputusan
     * - Mendeteksi anomali atau masalah sistem secara dini
     * 
     * Contoh penjadwalan di crontab:
     * 0 3 * * * /usr/bin/php /path/to/index.php cron generate_daily_report --token=CRON_TOKEN
     */
    public function generate_daily_report() {
        try {
            // Hanya bisa diakses melalui CLI atau dengan token khusus
            if (!$this->input->is_cli_request() && $this->input->get('token') != CRON_TOKEN) {
                show_error('Akses ditolak. Cron job hanya bisa diakses melalui CLI atau dengan token yang valid', 403);
            }
            
            $this->load->model('ReportModel');
            
            // Dapatkan data laporan harian
            $report_data = $this->ReportModel->get_daily_report();
            $date = date('Y-m-d');
            
            // Siapkan data untuk view
            $data = [
                'report' => $report_data,
                'date' => $date,
                'admin_email' => $this->config->item('admin_email')
            ];
            
            // Load view untuk email
            $html_content = $this->load->view('emails/daily_report', $data, TRUE);
            
            // Kirim email ke admin
            $this->load->library('email');
            $this->email->from($this->config->item('email_from'), 'Program Sedekah');
            $this->email->to($this->config->item('admin_email'));
            $this->email->subject("Laporan Harian Program Sedekah - {$date}");
            $this->email->message($html_content);
            $this->email->set_mailtype('html');
            
            if ($this->email->send()) {
                // Log aktivitas pengiriman laporan
                $this->LogModel->create_log([
                    'id_user' => 'system',
                    'action' => 'daily_report_sent',
                    'description' => "Laporan harian berhasil dikirim ke admin",
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'CRON',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                echo "Laporan harian berhasil dikirim ke admin\n";
            } else {
                throw new Exception("Gagal mengirim email laporan harian");
            }
            
        } catch (Exception $e) {
            // Log error jika terjadi masalah
            $this->LogModel->create_log([
                'id_user' => 'system',
                'action' => 'daily_report_error',
                'description' => 'Error pada proses pembuatan laporan harian: ' . $e->getMessage(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CRON',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            log_message('error', 'Cron job error (generate_daily_report): ' . $e->getMessage());
            echo "Error: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
}
