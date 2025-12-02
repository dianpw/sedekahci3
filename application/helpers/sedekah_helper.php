<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tampilkan notifikasi SweetAlert
 * 
 * @param string $type (success, error, warning, info)
 * @param string $title
 * @param string $message
 */
function show_alert($type, $title, $message) {
    $ci =& get_instance();
    $ci->session->set_flashdata('alert', [
        'type' => $type,
        'title' => $title,
        'message' => $message
    ]);
}

/**
 * Format angka sebagai uang
 * 
 * @param float $amount
 * @return string
 */
function format_currency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Dapatkan warna berdasarkan level
 * 
 * @param int $level
 * @return string
 */
function get_level_color($level) {
    switch ($level) {
        case 1:
            return '#ff9900'; // Orange terang
        case 2:
            return '#e68a00'; // Orange sedang
        case 3:
            return '#cc7a00'; // Orange gelap
        case 4:
            return '#b36b00'; // Orange sangat gelap
        default:
            return '#995c00';
    }
}
