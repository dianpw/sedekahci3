<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'network';
$this->load->view('templates/header', ['title' => 'Jaringan']);
?>
            <!-- Network Visualization -->
<div class="card-section">
    <div class="card-header">
        Pohon Jaringan Anda
    </div>
    <div class="card-body p-4">
        <div class="network-diagram position-relative" style="min-height: 500px;">
            <!-- SVG untuk garis penghubung -->
            <svg class="network-connections position-absolute w-100 h-100" style="top: 0; left: 0; z-index: 1;" xmlns="http://www.w3.org/2000/svg">
                <!-- Garis penghubung Level 0 ke Level 1 -->
                <?php if (!empty($network['level1'])): ?>
                <?php 
                $level1Count = count($network['level1']);
                $level1Spacing = 100 / ($level1Count + 1);
                ?>
                <?php for ($i = 1; $i <= $level1Count; $i++): ?>
                <line 
                    x1="50%" 
                    y1="10%" 
                    x2="<?= $level1Spacing * $i ?>%" 
                    y2="25%" 
                    stroke="#ff9900" 
                    stroke-width="1.5" 
                    stroke-dasharray="5,3" />
                <?php endfor; ?>
                <?php endif; ?>
                
                <!-- Garis penghubung Level 1 ke Level 2 -->
                <?php if (!empty($network['level2'])): ?>
                <?php 
                $level2Count = count($network['level2']);
                $level2Spacing = 100 / ($level2Count + 1);
                ?>
                <?php for ($i = 1; $i <= $level2Count; $i++): ?>
                <line 
                    x1="<?= $level2Spacing * $i ?>%" 
                    y1="25%" 
                    x2="<?= $level2Spacing * $i ?>%" 
                    y2="40%" 
                    stroke="#e68a00" 
                    stroke-width="1.5" 
                    stroke-dasharray="5,3" />
                <?php endfor; ?>
                <?php endif; ?>
                
                <!-- Garis penghubung Level 2 ke Level 3 -->
                <?php if (!empty($network['level3'])): ?>
                <?php 
                $level3Count = count($network['level3']);
                $level3Spacing = 100 / ($level3Count + 1);
                ?>
                <?php for ($i = 1; $i <= $level3Count; $i++): ?>
                <line 
                    x1="<?= $level3Spacing * $i ?>%" 
                    y1="40%" 
                    x2="<?= $level3Spacing * $i ?>%" 
                    y2="55%" 
                    stroke="#cc7a00" 
                    stroke-width="1.5" 
                    stroke-dasharray="5,3" />
                <?php endfor; ?>
                <?php endif; ?>
                
                <!-- Garis penghubung Level 3 ke Level 4 -->
                <?php if (!empty($network['level4'])): ?>
                <?php 
                $level4Count = count($network['level4']);
                $level4Spacing = 100 / ($level4Count + 1);
                ?>
                <?php for ($i = 1; $i <= $level4Count; $i++): ?>
                <line 
                    x1="<?= $level4Spacing * $i ?>%" 
                    y1="55%" 
                    x2="<?= $level4Spacing * $i ?>%" 
                    y2="70%" 
                    stroke="#b36b00" 
                    stroke-width="1.5" 
                    stroke-dasharray="5,3" />
                <?php endfor; ?>
                <?php endif; ?>
            </svg>
            
            <!-- Level 0 (User) - Paling Atas -->
            <div class="network-node level-0-node position-absolute" style="top: 10%; left: 50%; transform: translateX(-50%);">
                <div class="node-content bg-gradient-orange text-white text-center p-2" style="width: 100px; border-radius: 12px;">
                    <i class="fas fa-user-circle" style="font-size: 2.5rem;"></i>
                    <div class="font-weight-bold"><?= $user['full_name'] ?? 'Nama' ?></div>
                    <div class="small">@<?= $user['username'] ?? 'username' ?></div>
                    <span class="badge badge-pill bg-white text-orange mt-1" style="border-radius: 20px;">LVL 0</span>
                </div>
            </div>
            
            <!-- Level 1 -->
            <?php if (!empty($network['level1'])): ?>
            <div class="level-nodes level-1-nodes position-absolute w-100" style="top: 25%;">
                <div class="d-flex justify-content-center" style="width: 100%;">
                    <?php 
                    $level1Count = count($network['level1']);
                    $level1Spacing = 100 / ($level1Count + 1);
                    ?>
                    <?php foreach ($network['level1'] as $index => $member): ?>
                    <div class="network-node level-1-node mx-1" style="width: 80px;">
                        <div class="node-content bg-light text-center p-2" style="border: 2px solid #ff9900; border-radius: 12px;">
                            <i class="fas fa-user-circle" style="font-size: 1.8rem; color: #ff9900;"></i>
                            <div class="font-weight-bold" style="font-size: 0.85rem;"><?= substr($member['full_name'] ?? 'Nama', 0, 8) ?></div>
                            <div class="small" style="font-size: 0.75rem;">@<?= substr($member['username'] ?? 'username', 0, 8) ?></div>
                            <span class="badge badge-pill badge-level d-block mt-1" style="background-color: #ff9900; color: white; border-radius: 20px; font-size: 0.75rem;">LVL 1</span>
                            <div class="small mt-1" style="color: #ff9900; font-size: 0.75rem;">Rp 25.000</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Level 2 -->
            <?php if (!empty($network['level2'])): ?>
            <div class="level-nodes level-2-nodes position-absolute w-100" style="top: 40%;">
                <div class="d-flex justify-content-center" style="width: 100%;">
                    <?php 
                    $level2Count = count($network['level2']);
                    $level2Spacing = 100 / ($level2Count + 1);
                    ?>
                    <?php foreach ($network['level2'] as $index => $member): ?>
                    <div class="network-node level-2-node mx-1" style="width: 70px;">
                        <div class="node-content bg-light text-center p-2" style="border: 2px solid #e68a00; border-radius: 12px;">
                            <i class="fas fa-user-circle" style="font-size: 1.6rem; color: #e68a00;"></i>
                            <div class="font-weight-bold" style="font-size: 0.8rem;"><?= substr($member['full_name'] ?? 'Nama', 0, 6) ?></div>
                            <span class="badge badge-pill badge-level d-block mt-1" style="background-color: #e68a00; color: white; border-radius: 20px; font-size: 0.7rem;">LVL 2</span>
                            <div class="small mt-1" style="color: #e68a00; font-size: 0.7rem;">Rp 25.000</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Level 3 -->
            <?php if (!empty($network['level3'])): ?>
            <div class="level-nodes level-3-nodes position-absolute w-100" style="top: 55%;">
                <div class="d-flex justify-content-center" style="width: 100%;">
                    <?php 
                    $level3Count = count($network['level3']);
                    $level3Spacing = 100 / ($level3Count + 1);
                    ?>
                    <?php foreach ($network['level3'] as $index => $member): ?>
                    <div class="network-node level-3-node mx-1" style="width: 60px;">
                        <div class="node-content bg-light text-center p-2" style="border: 2px solid #cc7a00; border-radius: 12px;">
                            <i class="fas fa-user-circle" style="font-size: 1.4rem; color: #cc7a00;"></i>
                            <div class="font-weight-bold" style="font-size: 0.75rem;"><?= substr($member['full_name'] ?? 'Nama', 0, 5) ?></div>
                            <span class="badge badge-pill badge-level d-block mt-1" style="background-color: #cc7a00; color: white; border-radius: 20px; font-size: 0.65rem;">LVL 3</span>
                            <div class="small mt-1" style="color: #cc7a00; font-size: 0.65rem;">Rp 25.000</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Level 4 -->
            <?php if (!empty($network['level4'])): ?>
            <div class="level-nodes level-4-nodes position-absolute w-100" style="top: 70%;">
                <div class="d-flex justify-content-center" style="width: 100%;">
                    <?php 
                    $level4Count = count($network['level4']);
                    $level4Spacing = 100 / ($level4Count + 1);
                    ?>
                    <?php foreach ($network['level4'] as $index => $member): ?>
                    <div class="network-node level-4-node mx-1" style="width: 50px;">
                        <div class="node-content bg-light text-center p-2" style="border: 2px solid #b36b00; border-radius: 12px;">
                            <i class="fas fa-user-circle" style="font-size: 1.2rem; color: #b36b00;"></i>
                            <div class="font-weight-bold" style="font-size: 0.7rem;"><?= substr($member['full_name'] ?? 'Nama', 0, 4) ?></div>
                            <span class="badge badge-pill badge-level d-block mt-1" style="background-color: #b36b00; color: white; border-radius: 20px; font-size: 0.6rem;">LVL 4</span>
                            <div class="small mt-1" style="color: #b36b00; font-size: 0.6rem;">Rp 10.000</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="network-legend mt-4 d-flex justify-content-center flex-wrap">
            <div class="d-flex align-items-center mr-3 mb-2">
                <span class="legend-color" style="background-color: #ff9900; width: 15px; height: 15px; border-radius: 50%; margin-right: 8px;"></span>
                Level 1
            </div>
            <div class="d-flex align-items-center mr-3 mb-2">
                <span class="legend-color" style="background-color: #e68a00; width: 15px; height: 15px; border-radius: 50%; margin-right: 8px;"></span>
                Level 2
            </div>
            <div class="d-flex align-items-center mr-3 mb-2">
                <span class="legend-color" style="background-color: #cc7a00; width: 15px; height: 15px; border-radius: 50%; margin-right: 8px;"></span>
                Level 3
            </div>
            <div class="d-flex align-items-center mb-2">
                <span class="legend-color" style="background-color: #b36b00; width: 15px; height: 15px; border-radius: 50%; margin-right: 8px;"></span>
                Level 4
            </div>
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
            <!-- Network Legend -->
            <div class="card-section">
                <div class="card-header">
                    Informasi Jaringan
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="info-box bg-light">
                                <div class="info-box-icon bg-gradient-orange text-white">
                                    <i class="fas fa-sun"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text">Sistem Matahari (Unlimited Titik)</div>
                                    <div class="info-box-more">Setiap member yang Anda rekrut membuka posisi baru di jaringan Anda.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <div class="info-box-icon bg-gradient-orange text-white">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="info-box-content">
                                    <div class="info-box-text">Bonus Harian Otomatis</div>
                                    <div class="info-box-more">Bonus akan dihitung dan diproses setiap hari. Minimal penarikan Rp 50.000.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-light p-3 rounded-lg mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="font-weight-bold text-orange mb-3">Contoh Perhitungan</h5>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Level 1: 6 x Rp 25.000 = Rp 150.000</div>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Level 2: 6 x Rp 25.000 = Rp 150.000</div>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Level 3: 5 x Rp 25.000 = Rp 125.000</div>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Level 4: 3 x Rp 10.000 = Rp 30.000</div>
                                <div class="font-weight-bold mt-3">Total Penghasilan Hari Ini: Rp 455.000</div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="font-weight-bold text-orange mb-3">Struktur Jaringan</h5>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Total Anggota Langsung: <?= number_format($stats['level1'] ?? 0) ?></div>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Total Jaringan Aktif: <?= number_format(($stats['level1'] ?? 0) + ($stats['level2'] ?? 0) + ($stats['level3'] ?? 0) + ($stats['level4'] ?? 0)) ?></div>
                                <div class="mb-2"><i class="fas fa-circle text-orange mr-2"></i> Omset Keseluruhan: Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
