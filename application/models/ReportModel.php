<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class ReportModel
 * 
 * Model untuk mengelola laporan dalam Program Sedekah.
 * 
 * Sesuai ERD dan DFD terbaru, ReportModel mengelola:
 * - Laporan statistik harian dan bulanan
 * - Analisis pertumbuhan jaringan 4 level
 * - Pelaporan penggunaan PIN Normal dan PIN Marketing
 * - Monitoring pembayaran komisi harian
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Level 1: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 2: 6 anggota × Rp 25.000 = Rp 150.000
 * - Level 3: 5 anggota × Rp 25.000 = Rp 125.000
 * - Level 4: 3 anggota × Rp 10.000 = Rp 30.000
 * - Total potensial penghasilan harian: Rp 455.000
 * - Admin fee Rp 15.000 per pendaftaran dengan PIN Normal
 * - PIN Marketing tidak menghasilkan komisi
 * 
 * Laporan sangat penting karena:
 * - Transparansi sistem komisi harian
 * - Monitoring kesehatan jaringan matahari
 * - Analisis efektivitas penggunaan PIN
 * - Validasi struktur jaringan 4 level
 */
class ReportModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Mendapatkan laporan statistik harian untuk sistem
     * 
     * Sesuai ERD dan DFD terbaru, laporan harian mencakup:
     * - Total anggota dalam sistem (PIN Normal + Marketing)
     * - Jumlah pendaftaran baru hari ini dengan PIN Normal
     * - Jumlah pendaftaran baru hari ini dengan PIN Marketing
     * - Total pendapatan admin fee (Rp 15.000 per PIN Normal)
     * - Total komisi yang dibayarkan hari ini
     * - Total komisi yang masih pending (akan dibayarkan besok)
     * - Jumlah PIN Marketing yang kadaluarsa hari ini
     * 
     * Laporan ini digunakan untuk:
     * - Monitoring kesehatan sistem harian
     * - Validasi pembayaran komisi otomatis
     * - Analisis pertumbuhan jaringan per level
     * - Memastikan ketersediaan dana untuk pembayaran komisi
     * 
     * @return array Array data laporan statistik harian dengan format terstruktur
     */
    public function get_daily_report() {
        $report = [
            'total_members' => 0,
            'new_registrations_normal' => 0,    // Pendaftaran dengan PIN Normal
            'new_registrations_marketing' => 0, // Pendaftaran dengan PIN Marketing
            'admin_income' => 0,                // Admin fee dari PIN Normal
            'paid_commissions' => 0,            // Komisi yang sudah dibayarkan
            'pending_commissions' => 0,         // Komisi yang masih pending
            'expired_marketing_pins' => 0       // PIN Marketing yang kadaluarsa
        ];
        
        // Total members (semua anggota dalam sistem)
        $this->db->where('role', 'member');
        $this->db->where('deleted_at IS NULL');
        $report['total_members'] = $this->db->count_all_results('users');
        
        // Pendaftaran hari ini dengan PIN Normal
        $this->db->where('transaction_type', 'registration');
        $this->db->where('created_at >=', date('Y-m-d 00:00:00'));
        $this->db->where('created_at <=', date('Y-m-d 23:59:59'));
        $query = $this->db->get('transactions');
        $registrations = $query->result_array();
        
        $normal_count = 0;
        $marketing_count = 0;
        $admin_income = 0;
        
        foreach ($registrations as $reg) {
            if (isset($reg['pin_type']) && $reg['pin_type'] == 'normal') {
                $normal_count++;
                $admin_income += 15000; // Admin fee Rp 15.000 per PIN Normal
            } else {
                $marketing_count++;
            }
        }
        
        $report['new_registrations_normal'] = $normal_count;
        $report['new_registrations_marketing'] = $marketing_count;
        $report['admin_income'] = $admin_income;
        
        // Komisi yang sudah dibayarkan hari ini
        $this->db->select('SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('status', 'paid');
        $this->db->where('paid_date >=', date('Y-m-d 00:00:00'));
        $this->db->where('paid_date <=', date('Y-m-d 23:59:59'));
        $query = $this->db->get();
        $result = $query->row_array();
        $report['paid_commissions'] = $result['total'] ?: 0;
        
        // Komisi yang masih pending
        $this->db->select('SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('status', 'pending');
        $query = $this->db->get();
        $result = $query->row_array();
        $report['pending_commissions'] = $result['total'] ?: 0;
        
        // PIN Marketing yang kadaluarsa hari ini
        $this->db->where('pin_type', 'marketing');
        $this->db->where('status', 'inactive');
        $this->db->where('updated_at >=', date('Y-m-d 00:00:00'));
        $this->db->where('updated_at <=', date('Y-m-d 23:59:59'));
        $report['expired_marketing_pins'] = $this->db->count_all_results('marketing_pins');
        
        return $report;
    }
    
    /**
     * Mendapatkan laporan statistik bulanan untuk sistem
     * 
     * Sesuai ERD dan DFD terbaru, laporan bulanan mencakup:
     * - Total pendaftaran dengan PIN Normal
     * - Total pendaftaran dengan PIN Marketing
     * - Total admin fee dari pendaftaran PIN Normal
     * - Total komisi yang dibayarkan
     * - Rata-rata komisi per hari
     * - Jumlah member baru per level
     * - Pertumbuhan jaringan dibandingkan bulan sebelumnya
     * 
     * Laporan ini digunakan untuk:
     * - Analisis pertumbuhan jaringan bulanan
     * - Perencanaan strategi distribusi PIN
     * - Evaluasi efektivitas sistem komisi
     * - Laporan keuangan untuk admin
     * 
     * @param int $year Tahun laporan
     * @param int $month Bulan laporan (1-12)
     * @return array Array data laporan statistik bulanan dengan analisis mendalam
     */
    public function get_monthly_report($year, $month) {
        $report = [
            'total_registrations_normal' => 0,
            'total_registrations_marketing' => 0,
            'total_admin_income' => 0,
            'total_paid_commissions' => 0,
            'avg_daily_commissions' => 0,
            'new_members_by_level' => [
                'level1' => 0,
                'level2' => 0,
                'level3' => 0,
                'level4' => 0
            ],
            'growth_percentage' => 0
        ];
        
        // Pendaftaran bulan ini dengan PIN Normal
        $this->db->select('COUNT(*) as count');
        $this->db->from('transactions');
        $this->db->where('transaction_type', 'registration');
        $this->db->where('YEAR(created_at)', $year);
        $this->db->where('MONTH(created_at)', $month);
        $this->db->where('pin_type', 'normal');
        $query = $this->db->get();
        $result = $query->row_array();
        $normal_registrations = $result['count'] ?: 0;
        $report['total_registrations_normal'] = $normal_registrations;
        
        // Pendaftaran bulan ini dengan PIN Marketing
        $this->db->select('COUNT(*) as count');
        $this->db->from('transactions');
        $this->db->where('transaction_type', 'registration');
        $this->db->where('YEAR(created_at)', $year);
        $this->db->where('MONTH(created_at)', $month);
        $this->db->where('pin_type', 'marketing');
        $query = $this->db->get();
        $result = $query->row_array();
        $marketing_registrations = $result['count'] ?: 0;
        $report['total_registrations_marketing'] = $marketing_registrations;
        
        // Total admin income (Rp 15.000 per PIN Normal)
        $report['total_admin_income'] = $normal_registrations * 15000;
        
        // Komisi yang dibayarkan bulan ini
        $this->db->select('SUM(amount) as total');
        $this->db->from('commissions');
        $this->db->where('status', 'paid');
        $this->db->where('YEAR(paid_date)', $year);
        $this->db->where('MONTH(paid_date)', $month);
        $query = $this->db->get();
        $result = $query->row_array();
        $total_commissions = $result['total'] ?: 0;
        $report['total_paid_commissions'] = $total_commissions;
        
        // Rata-rata komisi per hari
        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $report['avg_daily_commissions'] = $days_in_month > 0 ? round($total_commissions / $days_in_month, 2) : 0;
        
        // Member baru per level
        $this->db->select('level, COUNT(*) as count');
        $this->db->from('networks');
        $this->db->where('YEAR(created_at)', $year);
        $this->db->where('MONTH(created_at)', $month);
        $this->db->where('level <=', 4);
        $this->db->group_by('level');
        $query = $this->db->get();
        $level_counts = $query->result_array();
        
        foreach ($level_counts as $level) {
            if ($level['level'] == 1) $report['new_members_by_level']['level1'] = $level['count'];
            elseif ($level['level'] == 2) $report['new_members_by_level']['level2'] = $level['count'];
            elseif ($level['level'] == 3) $report['new_members_by_level']['level3'] = $level['count'];
            elseif ($level['level'] == 4) $report['new_members_by_level']['level4'] = $level['count'];
        }
        
        // Hitung persentase pertumbuhan dibandingkan bulan sebelumnya
        $prev_month = $month == 1 ? 12 : $month - 1;
        $prev_year = $month == 1 ? $year - 1 : $year;
        
        $this->db->select('COUNT(*) as count');
        $this->db->from('transactions');
        $this->db->where('transaction_type', 'registration');
        $this->db->where('YEAR(created_at)', $prev_year);
        $this->db->where('MONTH(created_at)', $prev_month);
        $query = $this->db->get();
        $prev_total = $query->row_array()['count'] ?: 1; // Minimal 1 untuk menghindari pembagian dengan nol
        
        $current_total = $normal_registrations + $marketing_registrations;
        $report['growth_percentage'] = round(($current_total - $prev_total) / $prev_total * 100, 2);
        
        return $report;
    }
    
    /**
     * Mendapatkan laporan struktur jaringan untuk admin
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Level 1: 6 anggota dengan bonus Rp 25.000 per anggota
     * - Level 2: 6 anggota dengan bonus Rp 25.000 per anggota
     * - Level 3: 5 anggota dengan bonus Rp 25.000 per anggota
     * - Level 4: 3 anggota dengan bonus Rp 10.000 per anggota
     * - Total potensial penghasilan: Rp 455.000 per hari
     * 
     * Laporan ini menampilkan:
     * - Jumlah member aktif di setiap level
     * - Omset per level (komisi yang dihasilkan)
     * - Potensi penghasilan maksimum per level
     * - Persentase pencapaian target per level
     * - Rata-rata komisi per member
     * 
     * Digunakan untuk:
     * - Memantau kesehatan struktur jaringan
     * - Mengidentifikasi bottleneck dalam pertumbuhan
     * - Menganalisis distribusi komisi di seluruh jaringan
     * - Validasi sistem matahari unlimited titik
     * 
     * @return array Array data laporan struktur jaringan dengan analisis komprehensif
     */
    public function get_network_report() {
        $report = [
            'level1' => 0,
            'level2' => 0,
            'level3' => 0,
            'level4' => 0,
            'members_per_level' => [],
            'omset_per_level' => [],
            'potential_income' => [
                'level1' => 150000,  // 6 × Rp 25.000
                'level2' => 150000,  // 6 × Rp 25.000
                'level3' => 125000,  // 5 × Rp 25.000
                'level4' => 30000    // 3 × Rp 10.000
            ],
            'achievement_percentage' => []
        ];
        
        // Hitung member aktif per level
        $this->db->select('level, COUNT(*) as count');
        $this->db->from('networks');
        $this->db->where('level <=', 4);
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-30 days'))); // Member aktif 30 hari terakhir
        $this->db->group_by('level');
        $query = $this->db->get();
        
        $level_members = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
        foreach ($query->result_array() as $row) {
            if ($row['level'] <= 4) {
                $level_members[$row['level']] = $row['count'];
                $report['level' . $row['level']] = $row['count'];
                $report['members_per_level'][] = [
                    'level' => $row['level'],
                    'count' => $row['count'],
                    'max_capacity' => ($row['level'] == 4) ? 3 : 6
                ];
            }
        }
        
        // Hitung omset per level (komisi yang dihasilkan)
        $this->db->select('n.level, SUM(c.amount) as total');
        $this->db->from('commissions c');
        $this->db->join('networks n', 'c.new_member_id = n.member_id');
        $this->db->where('n.level <=', 4);
        $this->db->where('c.created_at >=', date('Y-m-01')); // Komisi bulan ini
        $this->db->group_by('n.level');
        $query = $this->db->get();
        
        foreach ($query->result_array() as $row) {
            if ($row['level'] <= 4) {
                $report['omset_per_level'][] = [
                    'level' => $row['level'],
                    'total' => $row['total'] ?: 0
                ];
                
                // Hitung persentase pencapaian target
                $potential = $report['potential_income']['level' . $row['level']];
                $achieved = $row['total'] ?: 0;
                $percentage = $potential > 0 ? round(($achieved / $potential) * 100, 2) : 0;
                
                $report['achievement_percentage'][] = [
                    'level' => $row['level'],
                    'percentage' => min(100, $percentage) // Maksimal 100%
                ];
            }
        }
        
        // Hitung rata-rata komisi per member
        $total_members = array_sum($level_members);
        $total_omset = array_sum(array_column($report['omset_per_level'], 'total'));
        
        $report['avg_commission_per_member'] = $total_members > 0 ? round($total_omset / $total_members, 2) : 0;
        $report['total_potential_income'] = array_sum($report['potential_income']);
        $report['total_current_income'] = $total_omset;
        
        return $report;
    }
    
    /**
     * Mendapatkan laporan penggunaan PIN (Normal dan Marketing)
     * 
     * Laporan ini sangat penting untuk manajemen sistem karena:
     * - PIN Normal menghasilkan komisi untuk upline
     * - PIN Marketing tidak menghasilkan komisi, hanya untuk pertumbuhan jaringan
     * - Admin memiliki kuota PIN yang perlu dipantau
     * - PIN Marketing memiliki masa berlaku terbatas
     * 
     * Data yang ditampilkan:
     * - Total PIN Normal yang digunakan
     * - Total PIN Marketing yang digunakan
     * - PIN Marketing aktif yang masih berlaku
     * - PIN Marketing kadaluarsa
     * - Distribusi PIN per bulan
     * - Rata-rata masa berlaku PIN Marketing
     * 
     * @return array Array data laporan penggunaan PIN
     */
    public function get_pin_report() {
        $report = [
            'normal_pins_used' => 0,
            'marketing_pins_used' => 0,
            'marketing_pins_active' => 0,
            'marketing_pins_expired' => 0,
            'avg_expiry_days' => 0
        ];
        
        // Total PIN Normal yang digunakan
        $this->db->where('pin_type', 'normal');
        $this->db->where('created_at >=', date('Y-m-01')); // Bulan ini
        $report['normal_pins_used'] = $this->db->count_all_results('transactions');
        
        // Total PIN Marketing yang digunakan
        $this->db->where('pin_type', 'marketing');
        $this->db->where('created_at >=', date('Y-m-01')); // Bulan ini
        $report['marketing_pins_used'] = $this->db->count_all_results('transactions');
        
        // PIN Marketing aktif
        $this->db->where('pin_type', 'marketing');
        $this->db->where('status', 'active');
        $this->db->where('expiry_date >', date('Y-m-d H:i:s'));
        $report['marketing_pins_active'] = $this->db->count_all_results('marketing_pins');
        
        // PIN Marketing kadaluarsa
        $this->db->where('pin_type', 'marketing');
        $this->db->where('status', 'inactive');
        $this->db->where('updated_at >=', date('Y-m-01')); // Kadaluarsa bulan ini
        $report['marketing_pins_expired'] = $this->db->count_all_results('marketing_pins');
        
        // Hitung rata-rata masa berlaku PIN Marketing
        $this->db->select('AVG(DATEDIFF(expiry_date, created_at)) as avg_days');
        $this->db->from('marketing_pins');
        $this->db->where('pin_type', 'marketing');
        $query = $this->db->get();
        $result = $query->row_array();
        $report['avg_expiry_days'] = round($result['avg_days'] ?: 7); // Default 7 hari
        
        return $report;
    }
    
    /**
     * Mendapatkan laporan transaksi bulanan
     * 
     * Sesuai ERD dan DFD terbaru, laporan transaksi mencakup:
     * - Transaksi pendaftaran (PIN Normal dan Marketing)
     * - Transaksi penarikan komisi
     * - Transaksi admin fee
     * - Riwayat penggunaan PIN
     * 
     * Data yang ditampilkan:
     * - ID transaksi
     * - Username member
     * - Jenis transaksi
     * - Jumlah nominal
     * - Status transaksi
     * - Tanggal transaksi
     * - Jenis PIN yang digunakan
     * 
     * @param int $year Tahun laporan
     * @param int $month Bulan laporan (1-12)
     * @return array Array data laporan transaksi bulanan
     */
    public function get_monthly_transaction_report($year, $month) {
        $this->db->select('t.*, u.username, u.pin_type, up.full_name');
        $this->db->from('transactions t');
        $this->db->join('users u', 't.id_user = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('YEAR(t.created_at)', $year);
        $this->db->where('MONTH(t.created_at)', $month);
        $this->db->order_by('t.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan laporan komisi detail per member
     * 
     * Laporan ini menampilkan:
     * - Daftar member yang menerima komisi
     * - Total komisi per member
     * - Jumlah komisi yang sudah dibayarkan
     * - Jumlah komisi yang masih pending
     * - Rata-rata komisi per hari
     * - Level teratas dalam jaringan
     * 
     * Digunakan untuk:
     * - Analisis performa member
     * - Identifikasi top earner
     * - Perencanaan insentif tambahan
     * - Validasi sistem komisi
     * 
     * @param string $user_id ID member untuk laporan individual (opsional)
     * @return array Array data laporan komisi detail
     */
    public function get_detailed_commission_report($user_id = null) {
        $this->db->select('c.id_user, u.username, up.full_name, SUM(c.amount) as total_earned, 
                          SUM(CASE WHEN c.status = "paid" THEN c.amount ELSE 0 END) as total_paid,
                          SUM(CASE WHEN c.status = "pending" THEN c.amount ELSE 0 END) as total_pending,
                          COUNT(c.id_commission) as total_transactions,
                          MAX(n.level) as max_level');
        $this->db->from('commissions c');
        $this->db->join('users u', 'c.id_user = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->join('networks n', 'c.new_member_id = n.member_id');
        
        if ($user_id) {
            $this->db->where('c.id_user', $user_id);
        }
        
        $this->db->where('c.created_at >=', date('Y-m-01')); // Komisi bulan ini
        $this->db->group_by('c.id_user');
        $this->db->order_by('total_earned', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
}
