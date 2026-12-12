<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$kategori = is_array($kategori ?? null) ? $kategori : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Edit Kategori</h4>
<a href="index.php?module=kategori&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4" style="max-width:500px">
<form method="POST" action="index.php?module=kategori&action=update">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idkategori" value="<?= (int)($kategori['idkategori'] ?? 0) ?>">
<div class="mb-3"><label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label><input type="text" name="namakategori" class="form-control" value="<?= $e($kategori['namakategori'] ?? '') ?>" required></div>
<button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
