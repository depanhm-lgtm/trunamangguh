<?= $this->extend('admin/ponsel/layouts/layout') ?>

<?= $this->section('content') ?>

<!-- Header Card -->
<div class="ponsel-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1 text-primary">
                <i class="bi bi-arrow-repeat me-1"></i> Sistem Rotasi Tugas
            </h6>
            <p class="text-muted small mb-0">Kelola jadwal dan giliran tugas anggota truna.</p>
        </div>
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;font-size:1.1rem;">
            <i class="bi bi-diagram-3"></i>
        </div>
    </div>
</div>

<!-- List of Rotation Modules -->
<div class="d-flex flex-column gap-3 mb-4">
    <?php 
        $rotationConfigs = [
            'mekemit' => [
                'title' => 'Giliran Mekemit',
                'desc' => 'Tugas jaga malam / piket pura',
                'icon' => 'bi-moon-stars-fill',
                'color' => '#6366f1',
                'bg' => '#e0e7ff',
                'url' => 'admin/sistem-rotasi/mekemit'
            ],
            'nunas' => [
                'title' => 'Giliran Nunas',
                'desc' => 'Tugas nunas tirta dan sarana upacara',
                'icon' => 'bi-cup-hot-fill',
                'color' => '#0284c7',
                'bg' => '#e0f2fe',
                'url' => 'admin/sistem-rotasi/nunas'
            ],
            'malang' => [
                'title' => 'Giliran Malang',
                'desc' => 'Tugas pengaturan upakara malang',
                'icon' => 'bi-signpost-split-fill',
                'color' => '#10b981',
                'bg' => '#dcfce7',
                'url' => 'admin/sistem-rotasi/malang'
            ],
            'pesuan-ambu' => [
                'title' => 'Pesuan Ambu',
                'desc' => 'Tugas perlengkapan dan sarana pesuan',
                'icon' => 'bi-box-seam-fill',
                'color' => '#f59e0b',
                'bg' => '#fef3c7',
                'url' => 'admin/sistem-rotasi/pesuan-ambu'
            ],
            'dudonan-banten' => [
                'title' => 'Dudonan Banten',
                'desc' => 'Penyusunan jadwal dudonan banten upacara',
                'icon' => 'bi-flower1',
                'color' => '#ec4899',
                'bg' => '#fce7f3',
                'url' => 'admin/sistem-rotasi/dudonan-banten'
            ],
            'dudonan-mendak' => [
                'title' => 'Dudonan Mendak',
                'desc' => 'Jadwal prosesi mendak dan pengiringan',
                'icon' => 'bi-compass-fill',
                'color' => '#8b5cf6',
                'bg' => '#ede9fe',
                'url' => 'admin/sistem-rotasi/dudonan-mendak'
            ]
        ];
    ?>

    <?php foreach ($rotationConfigs as $key => $rot): ?>
        <a href="<?= base_url($rot['url']) ?>" class="text-decoration-none">
            <div class="ponsel-card d-flex align-items-center justify-content-between p-3" style="transition: transform 0.15s ease;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 48px; height: 48px; border-radius: 14px; background: <?= $rot['bg'] ?>; color: <?= $rot['color'] ?>; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; flex-shrink: 0;">
                        <i class="bi <?= $rot['icon'] ?>"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;"><?= $rot['title'] ?></h6>
                        <p class="text-muted small mb-0" style="font-size: 0.75rem;"><?= $rot['desc'] ?></p>
                    </div>
                </div>
                <div class="text-muted">
                    <i class="bi bi-chevron-right fs-6"></i>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
