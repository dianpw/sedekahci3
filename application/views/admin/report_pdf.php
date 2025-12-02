<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan Program Sedekah - <?= $monthly_report['year'] ?>-<?= $monthly_report['month'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #e67e22;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #e67e22;
            margin: 10px 0;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .report-info {
            text-align: right;
            margin-bottom: 20px;
        }
        .report-info p {
            margin: 5px 0;
        }
        .summary-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .summary-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            width: 23%;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .summary-card h3 {
            color: #e67e22;
            margin-top: 0;
        }
        .summary-card .value {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #f5f5f5;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 8px 10px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .network-stats {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        .network-level {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            width: 23%;
            margin-bottom: 10px;
        }
        .level-1 { border-top: 4px solid #ff9900; }
        .level-2 { border-top: 4px solid #e68a00; }
        .level-3 { border-top: 4px solid #cc7a00; }
        .level-4 { border-top: 4px solid #b36b00; }
        .footer {
            text-align: center;
            margin-top: 50px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            color: #666;
            font-size: 12px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Bulanan Program Sedekah</h1>
        <p>Bulan: <?= date('F Y', strtotime($monthly_report['year'] . '-' . $monthly_report['month'] . '-01')) ?></p>
        <p>Dicetak pada: <?= date('d-m-Y H:i:s') ?></p>
    </div>
    
    <div class="report-info">
        <p><strong>Total Member Baru:</strong> <?= number_format($monthly_report['new_members']) ?></p>
        <p><strong>Total Pendapatan:</strong> Rp <?= number_format($monthly_report['total_income']) ?></p>
        <p><strong>Total Penarikan:</strong> Rp <?= number_format($monthly_report['total_withdrawals']) ?></p>
        <p><strong>Total Komisi:</strong> Rp <?= number_format($monthly_report['total_commissions']) ?></p>
    </div>
    
    <h2>Ringkasan Laporan</h2>
    <div class="summary-box">
        <div class="summary-card">
            <h3>Member Baru</h3>
            <div class="value"><?= number_format($monthly_report['new_members']) ?></div>
            <p>Jumlah member yang mendaftar bulan ini</p>
        </div>
        
        <div class="summary-card">
            <h3>Pendapatan</h3>
            <div class="value">Rp <?= number_format($monthly_report['total_income']) ?></div>
            <p>Total pendapatan dari pendaftaran member</p>
        </div>
        
        <div class="summary-card">
            <h3>Penarikan</h3>
            <div class="value">Rp <?= number_format($monthly_report['total_withdrawals']) ?></div>
            <p>Total penarikan komisi oleh member</p>
        </div>
        
        <div class="summary-card">
            <h3>Total Komisi</h3>
            <div class="value">Rp <?= number_format($monthly_report['total_commissions']) ?></div>
            <p>Total komisi yang telah dibayarkan</p>
        </div>
    </div>
    
    <h2>Rincian Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Tipe Transaksi</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transaction_report as $transaction): ?>
            <tr>
                <td><?= date('d-m-Y H:i', strtotime($transaction['created_at'])) ?></td>
                <td><?= $transaction['username'] ?></td>
                <td><?= $transaction['full_name'] ?></td>
                <td>
                    <?php if ($transaction['transaction_type'] == 'registration'): ?>
                        Pendaftaran
                    <?php elseif ($transaction['transaction_type'] == 'withdrawal'): ?>
                        Penarikan
                    <?php else: ?>
                        Komisi
                    <?php endif; ?>
                </td>
                <td>Rp <?= number_format($transaction['amount']) ?></td>
                <td>
                    <?= ucfirst($transaction['status']) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="page-break"></div>
    
    <h2>Statistik Jaringan</h2>
    <div class="network-stats">
        <div class="network-level level-1">
            <h3>Level 1</h3>
            <div class="value"><?= number_format($network_report['level1']) ?></div>
            <p>Member Langsung</p>
            <p>Omset: Rp <?= number_format($network_report['omset_per_level'][0]['total'] ?? 0) ?></p>
        </div>
        
        <div class="network-level level-2">
            <h3>Level 2</h3>
            <div class="value"><?= number_format($network_report['level2']) ?></div>
            <p>Member Tidak Langsung</p>
            <p>Omset: Rp <?= number_format($network_report['omset_per_level'][1]['total'] ?? 0) ?></p>
        </div>
        
        <div class="network-level level-3">
            <h3>Level 3</h3>
            <div class="value"><?= number_format($network_report['level3']) ?></div>
            <p>Member Tidak Langsung</p>
            <p>Omset: Rp <?= number_format($network_report['omset_per_level'][2]['total'] ?? 0) ?></p>
        </div>
        
        <div class="network-level level-4">
            <h3>Level 4</h3>
            <div class="value"><?= number_format($network_report['level4']) ?></div>
            <p>Member Tidak Langsung</p>
            <p>Omset: Rp <?= number_format($network_report['omset_per_level'][3]['total'] ?? 0) ?></p>
        </div>
    </div>
    
    <div class="footer">
        <p>Laporan ini dicetak secara otomatis oleh sistem Program Sedekah pada <?= date('d-m-Y H:i:s') ?></p>
        <p>© <?= date('Y') ?> Program Sedekah. All rights reserved.</p>
    </div>
</body>
</html>
