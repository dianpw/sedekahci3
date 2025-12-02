<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Hanya bisa diakses via CLI
        if (!$this->input->is_cli_request()) {
            show_error('This script can only be accessed via the command line.');
        }
        
        $this->load->library('migration');
    }

    public function index()
    {
        echo "Usage: php index.php migrate [version]\n";
        echo "Example: php index.php migrate latest\n";
        echo "         php index.php migrate 1\n";
        echo "         php index.php migrate current\n";
    }

    public function latest()
    {
        if ($this->migration->latest() === FALSE)
        {
            show_error($this->migration->error_string());
        }
        else
        {
            echo "Migrasi berhasil ke versi terbaru.\n";
        }
    }

    public function version($version)
    {
        if ($this->migration->version($version) === FALSE)
        {
            show_error($this->migration->error_string());
        }
        else
        {
            echo "Migrasi berhasil ke versi $version.\n";
        }
    }

    public function current()
    {
        $current_version = $this->migration->current();
        if ($current_version === FALSE)
        {
            show_error($this->migration->error_string());
        }
        else
        {
            echo "Versi migrasi saat ini: $current_version.\n";
        }
    }
}
