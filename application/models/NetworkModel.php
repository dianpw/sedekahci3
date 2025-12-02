<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class NetworkModel
 * 
 * Model untuk mengelola struktur jaringan dalam Program Sedekah.
 * 
 * Sesuai dengan ERD dan DFD terbaru, NetworkModel mengelola:
 * - Struktur jaringan 4 level sistem matahari unlimited titik
 * - Proses jaringan untuk PIN Normal (menghasilkan komisi) dan PIN Marketing (tanpa komisi)
 * - Perhitungan posisi dalam struktur jaringan
 * - Hubungan hierarchical antar member
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Level 1: 6 posisi member langsung dengan bonus Rp 25.000 per member
 * - Level 2: 6 posisi member dari sponsor langsung dengan bonus Rp 25.000 per member  
 * - Level 3: 5 posisi member dari level 2 dengan bonus Rp 25.000 per member
 * - Level 4: 3 posisi member dari level 3 dengan bonus Rp 10.000 per member
 * - Total potensial penghasilan harian: Rp 455.000
 * 
 * Perbedaan utama dalam proses jaringan:
 * - PIN Normal: Menghasilkan komisi untuk sponsor/upline (Level 1-4)
 * - PIN Marketing: Tidak menghasilkan komisi (hanya untuk pertumbuhan jaringan)
 */
class NetworkModel extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Proses pembangunan struktur jaringan untuk pendaftaran member baru
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Membuat hubungan sponsor-member dalam struktur jaringan 4 level
     * - Menentukan posisi member baru dalam jaringan sponsor
     * - Menghitung path jaringan untuk perhitungan komisi
     * - Hanya menghasilkan komisi jika menggunakan PIN Normal
     * 
     * Proses ini mengembalikan array path jaringan yang berisi:
     * [level => id_user] untuk setiap level (1-4)
     * 
     * @param string $sponsor_id ID sponsor yang merekrut member baru
     * @param string $new_user_id ID member baru yang didaftarkan
     * @return array|false Array path jaringan jika berhasil, false jika gagal
     */
    public function process_network($sponsor_id, $new_user_id) {
        // Mulai transaksi database untuk konsistensi data
        $this->db->trans_start();
        
        try {
            $network_path = [];
            
            // Level 1: Sponsor langsung
            $position = $this->find_available_position($sponsor_id);
            $this->db->insert('networks', [
                'id_network' => 'net_' . bin2hex(random_bytes(8)),
                'member_id' => $new_user_id,
                'sponsor_id' => $sponsor_id,
                'position' => $position,
                'level' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            $network_path[1] = $sponsor_id;
            
            // Level 2: Sponsor dari sponsor
            $level2_sponsor = $this->get_sponsor($sponsor_id);
            if ($level2_sponsor) {
                $position = $this->find_available_position($level2_sponsor);
                $this->db->insert('networks', [
                    'id_network' => 'net_' . bin2hex(random_bytes(8)),
                    'member_id' => $new_user_id,
                    'sponsor_id' => $level2_sponsor,
                    'position' => $position,
                    'level' => 2,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                $network_path[2] = $level2_sponsor;
                
                // Level 3: Sponsor dari sponsor sponsor
                $level3_sponsor = $this->get_sponsor($level2_sponsor);
                if ($level3_sponsor) {
                    $position = $this->find_available_position($level3_sponsor);
                    $this->db->insert('networks', [
                        'id_network' => 'net_' . bin2hex(random_bytes(8)),
                        'member_id' => $new_user_id,
                        'sponsor_id' => $level3_sponsor,
                        'position' => $position,
                        'level' => 3,
                        'created_at' => date('Y-m-d H:i:s')
                    ]);
                    $network_path[3] = $level3_sponsor;
                    
                    // Level 4: Sponsor dari sponsor sponsor sponsor
                    $level4_sponsor = $this->get_sponsor($level3_sponsor);
                    if ($level4_sponsor) {
                        $position = $this->find_available_position($level4_sponsor);
                        $this->db->insert('networks', [
                            'id_network' => 'net_' . bin2hex(random_bytes(8)),
                            'member_id' => $new_user_id,
                            'sponsor_id' => $level4_sponsor,
                            'position' => $position,
                            'level' => 4,
                            'created_at' => date('Y-m-d H:i:s')
                        ]);
                        $network_path[4] = $level4_sponsor;
                    }
                }
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaksi database gagal');
            }
            
            return $network_path;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error process_network: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Proses pembangunan struktur jaringan untuk pendaftaran dengan PIN Marketing
     * 
     * Khusus untuk member yang didaftarkan dengan PIN Marketing:
     * - Hanya mencatat hubungan sponsor-member langsung (Level 1)
     * - Tidak membangun struktur jaringan lengkap (Level 2-4)
     * - Tidak menghasilkan komisi untuk siapa pun
     * - Digunakan untuk keperluan marketing dan pertumbuhan jaringan
     * 
     * @param string $sponsor_id ID sponsor yang merekrut member baru
     * @param string $new_user_id ID member baru yang didaftarkan
     * @return bool True jika berhasil, false jika gagal
     */
    public function process_network_with_empty_points($sponsor_id, $new_user_id) {
        // Hanya mencatat hubungan sponsor-member langsung (Level 1)
        $position = $this->find_available_position($sponsor_id);
        
        return $this->db->insert('networks', [
            'id_network' => 'net_' . bin2hex(random_bytes(8)),
            'member_id' => $new_user_id,
            'sponsor_id' => $sponsor_id,
            'position' => $position,
            'level' => 1,
            'is_marketing_pin' => 1, // Tandai sebagai pendaftaran dengan PIN Marketing
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Mendapatkan sponsor dari user
     * 
     * Digunakan untuk melacak hierarki jaringan dalam sistem matahari unlimited titik.
     * Mengambil ID sponsor dari tabel users berdasarkan ID user.
     * 
     * @param string $user_id ID user yang akan dicari sponsornya
     * @return string|bool ID sponsor jika ditemukan, false jika tidak
     */
    public function get_sponsor($user_id) {
        $this->db->select('sponsor_id');
        $this->db->from('users');
        $this->db->where('id_user', $user_id);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get();
        
        if ($query->num_rows() == 1) {
            $result = $query->row_array();
            return $result['sponsor_id'];
        }
        return false;
    }
        
    /**
     * Mendapatkan path jaringan untuk user
     * 
     * Digunakan untuk:
     * - Menampilkan visualisasi jaringan dalam dashboard
     * - Menghitung komisi harian untuk sponsor/upline
     * - Menganalisis struktur jaringan per level
     * 
     * Hasil berupa array dengan format:
     * [level => id_user] untuk setiap level (1-4)
     * 
     * @param string $user_id ID user yang akan dicari path jaringannya
     * @return array Array path jaringan dengan key level
     */
    public function get_network_path($user_id) {
        $path = [];
        
        // Dapatkan sponsor langsung (level 1)
        $this->db->select('sponsor_id');
        $this->db->from('networks');
        $this->db->where('member_id', $user_id);
        $this->db->where('level', 1);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $sponsor_id = $query->row()->sponsor_id;
            $path[1] = $sponsor_id;
            
            // Dapatkan level 2 (sponsor dari sponsor)
            $level2_sponsor = $this->get_sponsor($sponsor_id);
            if ($level2_sponsor) {
                $path[2] = $level2_sponsor;
                
                // Dapatkan level 3 (sponsor dari sponsor sponsor)
                $level3_sponsor = $this->get_sponsor($level2_sponsor);
                if ($level3_sponsor) {
                    $path[3] = $level3_sponsor;
                    
                    // Dapatkan level 4 (sponsor dari sponsor sponsor sponsor)
                    $level4_sponsor = $this->get_sponsor($level3_sponsor);
                    if ($level4_sponsor) {
                        $path[4] = $level4_sponsor;
                    }
                }
            }
        }
        
        return $path;
    }
    
    /**
     * Menghitung total member per level dalam jaringan
     * 
     * Digunakan untuk:
     * - Menampilkan statistik jaringan di dashboard
     * - Menghitung potensial penghasilan harian
     * - Menganalisis pertumbuhan jaringan per level
     * 
     * Format hasil:
     * [
     *   'level1' => jumlah_member_level1,
     *   'level2' => jumlah_member_level2,
     *   'level3' => jumlah_member_level3,
     *   'level4' => jumlah_member_level4
     * ]
     * 
     * @param string $user_id ID user yang akan dihitung membernya
     * @return array Array jumlah member per level
     */
    public function count_members_by_level($user_id) {
        $counts = [
            'level1' => 0,
            'level2' => 0,
            'level3' => 0,
            'level4' => 0
        ];
        
        // Level 1: Member langsung yang didaftarkan
        $this->db->where('sponsor_id', $user_id);
        $this->db->where('level', 1);
        $counts['level1'] = $this->db->count_all_results('networks');
        
        // Level 2: Member dari member langsung
        $this->db->where('sponsor_id', $user_id);
        $this->db->where('level', 2);
        $counts['level2'] = $this->db->count_all_results('networks');
        
        // Level 3: Member dari member level 2
        $this->db->where('sponsor_id', $user_id);
        $this->db->where('level', 3);
        $counts['level3'] = $this->db->count_all_results('networks');
        
        // Level 4: Member dari member level 3
        $this->db->where('sponsor_id', $user_id);
        $this->db->where('level', 4);
        $counts['level4'] = $this->db->count_all_results('networks');
        
        return $counts;
    }

    /**
     * Menghitung jumlah member di level tertentu
     * 
     * Digunakan untuk:
     * - Menampilkan detail statistik member per level
     * - Menghitung omset per level berdasarkan komisi
     * - Validasi struktur jaringan
     * 
     * @param string $user_id ID user yang akan dihitung
     * @param int $level Level jaringan yang akan dihitung (1-4)
     * @return int Jumlah member di level tersebut
     */
    public function get_network_members_count($user_id, $level) {
        $this->db->where('sponsor_id', $user_id);
        $this->db->where('level', $level);
        return $this->db->count_all_results('networks');
    }

    /**
     * Mendapatkan struktur jaringan lengkap untuk user
     * 
     * Digunakan untuk visualisasi jaringan matahari unlimited titik.
     * Menampilkan semua member di keempat level dengan detail:
     * - ID member
     * - Username dan nama lengkap
     * - Level dalam struktur jaringan
     * - Tanggal bergabung
     * - Jenis PIN yang digunakan (Normal/Marketing)
     * 
     * Format hasil:
     * [
     *   'level1' => array_member_level1,
     *   'level2' => array_member_level2,
     *   'level3' => array_member_level3,
     *   'level4' => array_member_level4
     * ]
     * 
     * @param string $user_id ID user yang akan dilihat jaringannya
     * @return array Struktur jaringan dengan member per level
     */
    public function get_network_structure($user_id) {
        $structure = [
            'level1' => [],
            'level2' => [],
            'level3' => [],
            'level4' => []
        ];
        
        // Level 1: Member langsung (sponsor langsung)
        $this->db->select('n.id_network, n.member_id, n.position, n.level, u.username, u.pin_type, up.full_name, u.created_at');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('n.sponsor_id', $user_id);
        $this->db->where('n.level', 1);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('n.created_at', 'DESC');
        $query = $this->db->get();
        $structure['level1'] = $query->result_array();
        
        // Level 2: Member dari member langsung
        $this->db->select('n.id_network, n.member_id, n.position, n.level, u.username, u.pin_type, up.full_name');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('n.sponsor_id', $user_id);
        $this->db->where('n.level', 2);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('n.created_at', 'DESC');
        $query = $this->db->get();
        $structure['level2'] = $query->result_array();
        
        // Level 3: Member dari member level 2
        $this->db->select('n.id_network, n.member_id, n.position, n.level, u.username, u.pin_type, up.full_name');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('n.sponsor_id', $user_id);
        $this->db->where('n.level', 3);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('n.created_at', 'DESC');
        $query = $this->db->get();
        $structure['level3'] = $query->result_array();
        
        // Level 4: Member dari member level 3
        $this->db->select('n.id_network, n.member_id, n.position, n.level, u.username, u.pin_type, up.full_name');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('n.sponsor_id', $user_id);
        $this->db->where('n.level', 4);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('n.created_at', 'DESC');
        $query = $this->db->get();
        $structure['level4'] = $query->result_array();
        
        return $structure;
    }

    /**
     * Mendapatkan member langsung (Level 1) dari sponsor
     * 
     * Digunakan untuk:
     * - Menampilkan daftar member langsung di dashboard
     * - Menghitung komisi level 1
     * - Memantau aktivitas member langsung
     * 
     * @param string $user_id ID sponsor yang akan dicari member langsungnya
     * @return array Array member langsung dengan detail lengkap
     */
    public function get_direct_members($user_id) {
        $this->db->select('n.id_network, n.member_id, n.position, n.created_at, u.username, u.pin_type, up.full_name, up.phone, up.dana_account');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('n.sponsor_id', $user_id);
        $this->db->where('n.level', 1);
        $this->db->where('u.deleted_at IS NULL');
        $this->db->order_by('n.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * Mencari posisi yang tersedia di jaringan sponsor
     * 
     * Dalam sistem matahari unlimited titik Program Sedekah:
     * - Setiap sponsor memiliki maksimal 6 posisi untuk member langsung
     * - Posisi diisi dari 1-6 secara berurutan
     * - Jika semua posisi terisi, sistem akan mencari posisi di member lain
     * 
     * @param string $sponsor_id ID sponsor
     * @return int Posisi yang tersedia (1-6)
     */
    private function find_available_position($sponsor_id) {
        // Cari posisi yang sudah digunakan
        $this->db->select('position');
        $this->db->from('networks');
        $this->db->where('sponsor_id', $sponsor_id);
        $this->db->where('level', 1); // Hanya untuk level 1 (member langsung)
        $used_positions = $this->db->get()->result_array();
        
        $used = [];
        foreach ($used_positions as $pos) {
            $used[] = (int)$pos['position'];
        }
        
        // Cari posisi kosong pertama (1-6)
        for ($i = 1; $i <= 6; $i++) {
            if (!in_array($i, $used)) {
                return $i;
            }
        }
        
        // Jika tidak ada posisi kosong, kembalikan posisi 6 (fallback)
        return 6;
    }
    
    /**
     * Mendapatkan semua member dalam jaringan pribadi
     * 
     * Digunakan untuk:
     * - Analisis pertumbuhan jaringan keseluruhan
     * - Menghitung total member dalam jaringan
     * - Statistik untuk laporan admin
     * 
     * @param string $user_id ID user root jaringan
     * @return array Array semua member dalam jaringan
     */
    public function get_all_network_members($user_id) {
        // Ambil semua member di level 1
        $level1 = $this->get_network_members($user_id, 1);
        
        // Ambil semua member di level 2
        $level2 = $this->get_network_members($user_id, 2);
        
        // Ambil semua member di level 3
        $level3 = $this->get_network_members($user_id, 3);
        
        // Ambil semua member di level 4
        $level4 = $this->get_network_members($user_id, 4);
        
        return [
            'level1' => $level1,
            'level2' => $level2,
            'level3' => $level3,
            'level4' => $level4,
            'total_members' => count($level1) + count($level2) + count($level3) + count($level4)
        ];
    }
    
    /**
     * Mendapatkan member di level tertentu
     * 
     * @param string $user_id ID user root
     * @param int $level Level jaringan (1-4)
     * @return array Array member di level tersebut
     */
    private function get_network_members($user_id, $level) {
        $this->db->select('n.member_id, u.username, up.full_name, u.created_at, u.pin_type');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        $this->db->join('user_profiles up', 'u.id_user = up.id_user');
        $this->db->where('n.sponsor_id', $user_id);
        $this->db->where('n.level', $level);
        $this->db->where('u.deleted_at IS NULL');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    /**
     * Mendapatkan statistik jaringan untuk laporan
     * 
     * Digunakan untuk:
     * - Laporan harian/bulanan admin
     * - Analisis pertumbuhan jaringan
     * - Monitoring kesehatan sistem
     * 
     * @param string $user_id ID user (null untuk keseluruhan sistem)
     * @return array Array statistik jaringan
     */
    public function get_network_statistics($user_id = null) {
        $stats = [
            'total_members' => 0,
            'level1_members' => 0,
            'level2_members' => 0,
            'level3_members' => 0,
            'level4_members' => 0,
            'normal_pin_members' => 0,
            'marketing_pin_members' => 0,
            'active_members' => 0
        ];
        
        if ($user_id) {
            // Statistik untuk user tertentu
            $this->db->where('sponsor_id', $user_id);
        }
        
        // Total member
        $stats['total_members'] = $this->db->count_all_results('networks');
        
        // Member per level
        $this->db->select('level, COUNT(*) as count');
        $this->db->from('networks');
        if ($user_id) $this->db->where('sponsor_id', $user_id);
        $this->db->group_by('level');
        $level_counts = $this->db->get()->result_array();
        
        foreach ($level_counts as $count) {
            if ($count['level'] == 1) $stats['level1_members'] = $count['count'];
            elseif ($count['level'] == 2) $stats['level2_members'] = $count['count'];
            elseif ($count['level'] == 3) $stats['level3_members'] = $count['count'];
            elseif ($count['level'] == 4) $stats['level4_members'] = $count['count'];
        }
        
        // Jenis PIN
        $this->db->select('u.pin_type, COUNT(*) as count');
        $this->db->from('networks n');
        $this->db->join('users u', 'n.member_id = u.id_user');
        if ($user_id) $this->db->where('n.sponsor_id', $user_id);
        $this->db->group_by('u.pin_type');
        $pin_counts = $this->db->get()->result_array();
        
        foreach ($pin_counts as $count) {
            if ($count['pin_type'] == 'normal') $stats['normal_pin_members'] = $count['count'];
            elseif ($count['pin_type'] == 'marketing') $stats['marketing_pin_members'] = $count['count'];
        }
        
        return $stats;
    }
}
