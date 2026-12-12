<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$user = is_array($user ?? null) ? $user : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Detail User</h4></div>
<div class="d-flex gap-2">
<a href="index.php?module=user&action=edit&id=<?= (int)($user['iduser'] ?? 0) ?>" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
<a href="index.php?module=user&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
</div>
<div class="detail-card p-4">
<div class="row g-4">
<div class="col-md-3 text-center">
<?php if (!empty($user['foto'])): ?>
<img src="assets/images/user/<?= $e($user['foto']) ?>" class="img-fluid rounded" style="max-height:180px" alt="Foto">
<?php else: ?>
<i class="bi bi-person-circle text-secondary" style="font-size:6rem"></i>
<?php endif; ?>
</div>
<div class="col-md-9">
<table class="table table-borderless">
<tr><th width="140">ID</th><td>#<?= (int)($user['iduser'] ?? 0) ?></td></tr>
<tr><th>Nama</th><td class="fw-semibold"><?= $e($user['namauser'] ?? '') ?></td></tr>
<tr><th>Username</th><td><?= $e($user['username'] ?? '') ?></td></tr>
<tr><th>No HP</th><td><?= $e($user['nohp'] ?? '-') ?></td></tr>
<tr><th>Alamat</th><td><?= nl2br($e($user['alamat'] ?? '-')) ?></td></tr>
</table>
</div>
</div>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
