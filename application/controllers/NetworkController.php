<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class NetworkController
 * 
 * Controller untuk mengelola fitur jaringan dalam Program Sedekah.
 * 
 * Dalam sistem matahari unlimited titik Program Sedekah:
 * - Mengelola visualisasi struktur jaringan 4 level berdasarkan sistem matahari
 * - Menampilkan member di setiap level dengan potensi komisi yang berbeda:
 *   * Level 1-3: Rp 25.000 per member (hanya untuk PIN Normal)
 *   * Level 4: Rp 10.000 per member (hanya untuk PIN Normal)
 * - PIN Marketing tidak menghasilkan komisi untuk siapa pun
 * - Total potensial penghasilan harian: Rp 455.000
 *   (6×Rp25.000 + 6×Rp25.000 + 5×Rp25.000 + 3×Rp10.000)
 * 
 * Struktur jaringan matahari unlimited titik memungkinkan:
 * - Setiap anggota yang direkrut membuka posisi baru di jaringan
 * - Komisi dibayarkan otomatis setiap hari jika saldo >= Rp 50.000
 * - Pembayaran komisi melalui akun Dana yang terdaftar
 */
class NetworkController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Cek apakah user sudah login sebelum mengakses halaman jaringan
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Muat model yang diperlukan sesuai ERD terbaru
        $this->load->model('NetworkModel');
        $this->load->model('UserModel');
        $this->load->model('CommissionModel');
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
    }
    
    /**
     * Menampilkan halaman jaringan utama
     * 
     * Halaman ini menampilkan struktur jaringan matahari 4 level:
     * - Level 1: 6 posisi member langsung (sponsor langsung)
     * - Level 2: 6 posisi member dari sponsor langsung
     * - Level 3: 5 posisi member dari level 2
     * - Level 4: 3 posisi member dari level 3
     * 
     * Data yang ditampilkan:
     * - Visualisasi pohon jaringan dalam format grafis
     * - Jumlah member aktif di setiap level
     * - Omset per level berdasarkan komisi harian
     * - Status PIN Normal dan PIN Marketing yang digunakan
     * 
     * Proses yang dilakukan:
     * 1. Mengambil data pengguna dari UserModel
     * 2. Mendapatkan struktur jaringan lengkap dari NetworkModel
     * 3. Menghitung statistik jaringan per level
     * 4. Memisahkan member berdasarkan jenis PIN yang digunakan
     */
    public function index() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user lengkap dari UserModel
        $user = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan struktur jaringan lengkap sesuai sistem matahari
        $network = $this->NetworkModel->get_network_structure($user_id);
        
        // Dapatkan statistik jaringan per level
        $stats = $this->UserModel->get_user_statistics($user_id);
        
        // Dapatkan jumlah PIN Normal dan Marketing yang digunakan di jaringan
        $pin_stats = [
            'normal_pins_used' => $this->NormalPinModel->count_used_pins_in_network($user_id),
            'marketing_pins_used' => $this->MarketingPinModel->count_used_pins_in_network($user_id)
        ];
        
        // Siapkan data lengkap untuk view
        $data = [
            'user' => $user,
            'network' => $network,
            'stats' => $stats,
            'pin_stats' => $pin_stats
        ];
        
        // Load view halaman jaringan dengan data lengkap
        $this->load->view('member/network', $data);
    }
    
    /**
     * Menghasilkan data untuk visualisasi jaringan dalam format JSON
     * 
     * Menghasilkan format data yang kompatibel dengan D3.js untuk visualisasi interaktif:
     * - Nodes: Semua member dalam struktur jaringan matahari
     * - Links: Hubungan hierarkis antar member (sponsor-downline)
     * - Level: Tingkatan member dalam struktur (0-4)
     * - Value: Ukuran node berdasarkan level (root memiliki ukuran terbesar)
     * 
     * Struktur data mengikuti sistem matahari unlimited titik:
     * - Level 0: User saat ini (root dari jaringan)
     * - Level 1: Member langsung yang didaftarkan (sponsor langsung)
     * - Level 2: Member dari member level 1 (sponsor dari sponsor)
     * - Level 3: Member dari member level 2 (sponsor dari sponsor sponsor)
     * - Level 4: Member dari member level 3 (sponsor dari sponsor sponsor sponsor)
     * 
     * Format output:
     * {
     *   "nodes": [
     *     {"id": "user_id", "name": "username", "full_name": "Nama Lengkap", "level": 0, "value": 10, "pin_type": "normal/marketing"},
     *     ...
     *   ],
     *   "links": [
     *     {"source": "user_id", "target": "member_id"},
     *     ...
     *   ]
     * }
     */
    public function visualize() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan struktur jaringan lengkap dari NetworkModel
        $network = $this->NetworkModel->get_network_structure($user_id);
        
        // Format data untuk visualisasi D3.js
        $nodes = [];
        $links = [];
        
        // Tambahkan user saat ini sebagai root (Level 0)
        $user = $this->UserModel->get_user_by_id($user_id);
        $nodes[] = [
            'id' => $user_id,
            'name' => $user['username'],
            'full_name' => $user['full_name'],
            'level' => 0,
            'value' => 10, // Ukuran node root terbesar
            'pin_type' => 'root'
        ];
        
        // Tambahkan member level 1 (sponsor langsung - maksimum 6 posisi)
        foreach ($network['level1'] as $member) {
            $pin_info = $this->get_member_pin_info($member['id_user']);
            $nodes[] = [
                'id' => $member['id_user'],
                'name' => $member['username'],
                'full_name' => $member['full_name'],
                'level' => 1,
                'value' => 8, // Ukuran node lebih kecil dari root
                'pin_type' => $pin_info['pin_type']
            ];
            $links[] = [
                'source' => $user_id,
                'target' => $member['id_user']
            ];
        }
        
        // Tambahkan member level 2 (dari level 1 - maksimum 6 posisi)
        foreach ($network['level2'] as $member) {
            $pin_info = $this->get_member_pin_info($member['id_user']);
            $nodes[] = [
                'id' => $member['id_user'],
                'name' => $member['username'],
                'full_name' => $member['full_name'],
                'level' => 2,
                'value' => 6, // Ukuran node lebih kecil lagi
                'pin_type' => $pin_info['pin_type']
            ];
            $links[] = [
                'source' => $user_id,
                'target' => $member['id_user']
            ];
        }
        
        // Tambahkan member level 3 (dari level 2 - maksimum 5 posisi)
        foreach ($network['level3'] as $member) {
            $pin_info = $this->get_member_pin_info($member['id_user']);
            $nodes[] = [
                'id' => $member['id_user'],
                'name' => $member['username'],
                'full_name' => $member['full_name'],
                'level' => 3,
                'value' => 4, // Ukuran node lebih kecil lagi
                'pin_type' => $pin_info['pin_type']
            ];
            $links[] = [
                'source' => $user_id,
                'target' => $member['id_user']
            ];
        }
        
        // Tambahkan member level 4 (dari level 3 - maksimum 3 posisi)
        foreach ($network['level4'] as $member) {
            $pin_info = $this->get_member_pin_info($member['id_user']);
            $nodes[] = [
                'id' => $member['id_user'],
                'name' => $member['username'],
                'full_name' => $member['full_name'],
                'level' => 4,
                'value' => 2, // Ukuran node terkecil
                'pin_type' => $pin_info['pin_type']
            ];
            $links[] = [
                'source' => $user_id,
                'target' => $member['id_user']
            ];
        }
        
        // Siapkan data untuk respons JSON
        $data = [
            'nodes' => $nodes,
            'links' => $links,
            'stats' => [
                'total_members' => count($nodes) - 1, // Minus root
                'level1_members' => count($network['level1']),
                'level2_members' => count($network['level2']),
                'level3_members' => count($network['level3']),
                'level4_members' => count($network['level4'])
            ]
        ];
        
        // Set header content type untuk JSON
        header('Content-Type: application/json');
        
        // Kembalikan data dalam format JSON
        echo json_encode($data);
    }
    
    /**
     * Mendapatkan informasi PIN untuk member tertentu
     * 
     * Mengambil informasi jenis PIN yang digunakan untuk pendaftaran member:
     * - normal: Member didaftarkan dengan PIN Normal (menghasilkan komisi)
     * - marketing: Member didaftarkan dengan PIN Marketing (tidak menghasilkan komisi)
     * 
     * Digunakan untuk:
     * - Memberikan visualisasi berbeda pada node member
     * - Menghitung potensi komisi per level
     * - Menganalisis pertumbuhan jaringan berdasarkan jenis PIN
     * 
     * @param string $member_id ID member yang akan dicek
     * @return array Informasi PIN member
     */
    private function get_member_pin_info($member_id) {
        // Dapatkan informasi member lengkap
        $member = $this->UserModel->get_user_by_id($member_id);
        
        return [
            'pin_type' => $member['pin_type'] ?? 'normal',
            'pin_status' => $member['status'] ?? 'active'
        ];
    }
}
