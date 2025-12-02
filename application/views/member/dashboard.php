<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'dashboard';
$this->load->view('templates/header', ['title' => 'Dashboard']);
?>
            <!-- Welcome Section -->
            <div class="card-section">
                <div class="card-header">
                    Selamat Datang, <?= $user['full_name'] ?? 'Nama Pengguna' ?>!
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="d-inline-block bg-gradient-orange text-white px-4 py-2 rounded-pill">
                            Program Sedekah - Sistem Matahari dengan Unlimited Titik
                        </div>
                    </div>
                    
                    <div class="text-center mb-4">
                        <div class="d-inline-block bg-light px-4 py-3 rounded-lg">
                            <div class="h5 text-muted">Total Penghasilan Hari Ini</div>
                            <div class="h3 font-weight-bold">Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-orange text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold"><?= number_format($stats['level1'] ?? 0) ?></div>
                                        <div class="small">Level 1</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Omset: Rp <?= number_format(($stats['level1'] ?? 0) * 25000) ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-blue text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold"><?= number_format($stats['level2'] ?? 0) ?></div>
                                        <div class="small">Level 2</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Omset: Rp <?= number_format(($stats['level2'] ?? 0) * 25000) ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-purple text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold"><?= number_format($stats['level3'] ?? 0) ?></div>
                                        <div class="small">Level 3</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Omset: Rp <?= number_format(($stats['level3'] ?? 0) * 25000) ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-card bg-gradient-red text-white">
                                <div class="d-flex align-items-center p-3">
                                    <div class="icon bg-white bg-opacity-20 rounded">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="h5 font-weight-bold"><?= number_format($stats['level4'] ?? 0) ?></div>
                                        <div class="small">Level 4</div>
                                    </div>
                                </div>
                                <div class="px-3 pb-3">
                                    <div class="small">Omset: Rp <?= number_format(($stats['level4'] ?? 0) * 10000) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Network Visualization -->
            <div class="card-section">
                <div class="card-header">
                    Struktur Jaringan Sistem Matahari
                </div>
                <div class="card-body p-4">
                    <div class="network-diagram">
                        <!-- Level 0 (User) -->
                        <div class="network-node level-0-node">
                            <div class="node-content bg-gradient-orange text-white" style="width: 100px;">
                                <i class="fas fa-user-circle" style="font-size: 2.5rem;"></i>
                                <div class="font-weight-bold"><?= $user['full_name'] ?? 'Nama' ?></div>
                                <div class="small">@<?= $user['username'] ?? 'username' ?></div>
                                <span class="badge badge-pill bg-white text-orange" style="margin-top: 5px;">LVL 0</span>
                            </div>
                        </div>
                        
                        <!-- Level 1 -->
                        <?php if (!empty($network['level1'])): ?>
                        <div class="level-nodes level-1-nodes" style="text-align: center; width: 100%;">
                            <?php 
                            $level1Count = count($network['level1']);
                            $level1Width = 100 / ($level1Count + 1);
                            ?>
                            <?php foreach ($network['level1'] as $index => $member): ?>
                            <div class="network-node level-1-node" style="display: inline-block; margin: 0 <?= (100 / ($level1Count + 1)) / 2 ?>%;">
                                <div class="node-content bg-light" style="width: 80px; border: 2px solid #ff9900;">
                                    <i class="fas fa-user-circle" style="font-size: 1.8rem; color: #ff9900;"></i>
                                    <div class="font-weight-bold"><?= substr($member['full_name'] ?? 'Nama', 0, 8) ?></div>
                                    <span class="badge badge-pill badge-level" style="background-color: #ff9900; color: white;">LVL 1</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Level 2 -->
                        <?php if (!empty($network['level2'])): ?>
                        <div class="level-nodes level-2-nodes" style="text-align: center; width: 100%; margin-top: 80px;">
                            <?php 
                            $level2Count = count($network['level2']);
                            $level2Width = 100 / ($level2Count + 1);
                            ?>
                            <?php foreach ($network['level2'] as $index => $member): ?>
                            <div class="network-node level-2-node" style="display: inline-block; margin: 0 <?= (100 / ($level2Count + 1)) / 2 ?>%;">
                                <div class="node-content bg-light" style="width: 70px; border: 2px solid #e68a00;">
                                    <i class="fas fa-user-circle" style="font-size: 1.6rem; color: #e68a00;"></i>
                                    <div class="font-weight-bold"><?= substr($member['full_name'] ?? 'Nama', 0, 6) ?></div>
                                    <span class="badge badge-pill badge-level" style="background-color: #e68a00; color: white; font-size: 0.8rem;">LVL 2</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Level 3 -->
                        <?php if (!empty($network['level3'])): ?>
                        <div class="level-nodes level-3-nodes" style="text-align: center; width: 100%; margin-top: 80px;">
                            <?php 
                            $level3Count = count($network['level3']);
                            $level3Width = 100 / ($level3Count + 1);
                            ?>
                            <?php foreach ($network['level3'] as $index => $member): ?>
                            <div class="network-node level-3-node" style="display: inline-block; margin: 0 <?= (100 / ($level3Count + 1)) / 2 ?>%;">
                                <div class="node-content bg-light" style="width: 60px; border: 2px solid #cc7a00;">
                                    <i class="fas fa-user-circle" style="font-size: 1.4rem; color: #cc7a00;"></i>
                                    <div class="font-weight-bold"><?= substr($member['full_name'] ?? 'Nama', 0, 5) ?></div>
                                    <span class="badge badge-pill badge-level" style="background-color: #cc7a00; color: white; font-size: 0.7rem;">LVL 3</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Level 4 -->
                        <?php if (!empty($network['level4'])): ?>
                        <div class="level-nodes level-4-nodes" style="text-align: center; width: 100%; margin-top: 80px;">
                            <?php 
                            $level4Count = count($network['level4']);
                            $level4Width = 100 / ($level4Count + 1);
                            ?>
                            <?php foreach ($network['level4'] as $index => $member): ?>
                            <div class="network-node level-4-node" style="display: inline-block; margin: 0 <?= (100 / ($level4Count + 1)) / 2 ?>%;">
                                <div class="node-content bg-light" style="width: 50px; border: 2px solid #b36b00;">
                                    <i class="fas fa-user-circle" style="font-size: 1.2rem; color: #b36b00;"></i>
                                    <div class="font-weight-bold"><?= substr($member['full_name'] ?? 'Nama', 0, 4) ?></div>
                                    <span class="badge badge-pill badge-level" style="background-color: #b36b00; color: white; font-size: 0.6rem;">LVL 4</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="network-legend mt-4">
                        <div class="legend-item"><span class="legend-color" style="background-color: #ff9900;"></span> Level 1</div>
                        <div class="legend-item"><span class="legend-color" style="background-color: #e68a00;"></span> Level 2</div>
                        <div class="legend-item"><span class="legend-color" style="background-color: #cc7a00;"></span> Level 3</div>
                        <div class="legend-item"><span class="legend-color" style="background-color: #b36b00;"></span> Level 4</div>
                    </div>
                    
                    <div class="bg-light p-3 rounded-lg mt-3">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle text-orange mt-1 mr-2"></i>
                            <div>
                                <strong>Sistem Matahari Unlimited:</strong> Setiap anggota yang Anda rekrut membuka posisi baru di jaringan Anda. 
                                Bonus otomatis harian ketika mencapai minimum penarikan Rp 50.000.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
