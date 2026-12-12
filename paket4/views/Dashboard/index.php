<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>

<style>
body { background: #f4f6f9; }
.dashboard-layout { display: flex; min-height: 100vh; }
.dashboard-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.dashboard-content { flex: 1; padding: 22px; }
.stat-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.05); padding: 20px; }
.stat-card h3 { font-size: 1.8rem; font-weight: 700; margin-bottom: 0; }
.stat-card .label { color: #78909c; font-size: 13px; }
</style>

<div class="dashboard-layout">
    <?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
        <div class="dashboard-content">

            <?php if ($flash): ?>
            <div class="alert alert-<?= $e($flash['type']) ?> alert-dismissible fade show py-2">
                <?= $e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="mb-4">
                <h4 class="fw-bold mb-1">Dashboard</h4>
                <p class="text-muted mb-0">Ringkasan data Klinik Ahmadi</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="label"><i class="bi bi-people me-1"></i> Total User</div>
                        <h3 class="text-primary"><?= (int)($statUser['total_user'] ?? 0) ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="label"><i class="bi bi-person-vcard me-1"></i> Total Pasien</div>
                        <h3 class="text-success"><?= (int)($statPasien['total_pasien'] ?? 0) ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="label"><i class="bi bi-person-badge me-1"></i> Total Dokter</div>
                        <h3 class="text-info"><?= (int)($statDokter['total_dokter'] ?? 0) ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="label"><i class="bi bi-capsule me-1"></i> Total Obat</div>
                        <h3 class="text-warning"><?= (int)($statObat['total_obat'] ?? 0) ?></h3>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="label">Pendaftaran Menunggu</div>
                        <h3 class="text-warning"><?= (int)($statPendaftaran['menunggu'] ?? 0) ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="label">Pendaftaran Disetujui</div>
                        <h3 class="text-success"><?= (int)($statPendaftaran['disetujui'] ?? 0) ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="label">Total Stok Obat</div>
                        <h3 class="text-primary"><?= number_format((int)($statObat['total_stok'] ?? 0), 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>

        </div>
        <?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
    </div>
</div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
