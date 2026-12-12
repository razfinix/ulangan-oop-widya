<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$merk = is_array($merk ?? null) ? $merk : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Edit Merk</h4></div>
<a href="index.php?module=merk&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4" style="max-width:500px">
<form method="POST" action="index.php?module=merk&action=update">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idmerk" value="<?= (int)($merk['idmerk'] ?? 0) ?>">
<div class="mb-3"><label class="form-label fw-semibold">Nama Merk <span class="text-danger">*</span></label><input type="text" name="namamerk" class="form-control" value="<?= $e($merk['namamerk'] ?? '') ?>" required></div>
<div class="d-flex gap-2 justify-content-end">
<a href="index.php?module=merk&action=index" class="btn btn-light border">Batal</a>
<button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
</div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
