<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DashboardController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Cek apakah user sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Muat model-model yang diperlukan
        $this->load->model('UserModel');
        $this->load->model('CommissionModel');
        $this->load->model('NetworkModel');
        $this->load->model('TransactionModel');
        
        // Muat model PIN
        $this->load->model('NormalPinModel');
        $this->load->model('MarketingPinModel');
    }
    
    public function index() {
        $user_id = $this->session->userdata('id_user');
        
        // Dapatkan data user
        $data['user'] = $this->UserModel->get_user_by_id($user_id);
        
        // Dapatkan statistik user
        $data['stats'] = $this->UserModel->get_user_statistics($user_id);
        
        // Dapatkan pending balance
        $data['pending_balance'] = $this->CommissionModel->get_pending_balance($user_id);
        
        // Dapatkan data PIN Normal dan Marketing
        $data['normal_pins'] = $this->NormalPinModel->count_user_pins($user_id);
        $data['marketing_pins'] = $this->MarketingPinModel->count_user_pins($user_id);
        
        // Dapatkan 5 transaksi terbaru
        $data['recent_transactions'] = $this->TransactionModel->get_transaction_history($user_id, 5, 0);
        
        // Dapatkan struktur jaringan
        $data['network'] = $this->NetworkModel->get_network_structure($user_id);
        
        // Jika admin, tampilkan laporan admin
        if ($this->session->userdata('role') == 'admin') {
            $this->load->model('ReportModel');
            $data['daily_report'] = $this->ReportModel->get_daily_report();
            $data['network_report'] = $this->ReportModel->get_network_report();
            
            $this->load->view('admin/dashboard', $data);
        } else {
            $this->load->view('member/dashboard', $data);
        }
    }
}
