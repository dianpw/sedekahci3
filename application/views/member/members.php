<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_tab = 'members';
$this->load->view('templates/header', ['title' => 'Anggota']);
?>
            <!-- Members List -->
            <div class="card-section">
                <div class="card-header">
                    Daftar Anggota Jaringan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID Anggota</th>
                                    <th>Nama</th>
                                    <th>Level</th>
                                    <th>Tanggal Gabung</th>
                                    <th>Sponsor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($network['level1']) && empty($network['level2']) && empty($network['level3']) && empty($network['level4'])): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-exclamation-circle text-warning mr-2"></i> Tidak ada anggota dalam jaringan Anda
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php 
                                $all_members = [];
                                if (!empty($network['level1'])) {
                                    foreach ($network['level1'] as $member) {
                                        $all_members[] = array_merge($member, ['level' => 'LVL 1']);
                                    }
                                }
                                if (!empty($network['level2'])) {
                                    foreach ($network['level2'] as $member) {
                                        $all_members[] = array_merge($member, ['level' => 'LVL 2']);
                                    }
                                }
                                if (!empty($network['level3'])) {
                                    foreach ($network['level3'] as $member) {
                                        $all_members[] = array_merge($member, ['level' => 'LVL 3']);
                                    }
                                }
                                if (!empty($network['level4'])) {
                                    foreach ($network['level4'] as $member) {
                                        $all_members[] = array_merge($member, ['level' => 'LVL 4']);
                                    }
                                }
                                ?>
                                <?php foreach ($all_members as $member): ?>
                                <tr>
                                    <td><?= $member['username'] ?></td>
                                    <td class="font-weight-bold"><?= $member['full_name'] ?? 'Nama Anggota' ?></td>
                                    <td>
                                        <span class="badge badge-level" style="
                                            <?php if ($member['level'] == 'LVL 1'): ?>
                                                background-color: #fd7e14; color: white;
                                            <?php elseif ($member['level'] == 'LVL 2'): ?>
                                                background-color: #007bff; color: white;
                                            <?php elseif ($member['level'] == 'LVL 3'): ?>
                                                background-color: #6f42c1; color: white;
                                            <?php else: ?>
                                                background-color: #dc3545; color: white;
                                            <?php endif; ?>">
                                            <?= $member['level'] ?? 'LVL N/A' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($member['created_at'] ?? date('Y-m-d'))) ?></td>
                                    <td><?= $user['full_name'] ?? 'Andi Pratama' ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Network Statistics -->
            <div class="card-section">
                <div class="card-header">
                    Statistik Jaringan
                </div>
                <div class="card-body p-4">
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
                                    <div class="small">Anggota Langsung</div>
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
                                    <div class="small">Sponsor dari Sponsor Level 1</div>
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
                                    <div class="small">Sponsor dari Sponsor Level 2</div>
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
                                    <div class="small">Sponsor dari Sponsor Level 3</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-light p-3 rounded-lg mt-3">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle text-orange mt-1 mr-2"></i>
                            <div>
                                <strong>Total Jaringan:</strong> <?= number_format(($stats['level1'] ?? 0) + ($stats['level2'] ?? 0) + ($stats['level3'] ?? 0) + ($stats['level4'] ?? 0)) ?> anggota aktif<br>
                                <strong>Omset Keseluruhan:</strong> Rp <?= number_format(($stats['level1'] * 25000) + ($stats['level2'] * 25000) + ($stats['level3'] * 25000) + ($stats['level4'] * 10000)) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php $this->load->view('templates/footer'); ?>
