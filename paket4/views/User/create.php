<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Tambah User</h4><p class="text-muted mb-0">Buat akun pengguna baru</p></div>
<a href="index.php?module=user&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4">
<form method="POST" action="index.php?module=user&action=store" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Nama User <span class="text-danger">*</span></label><input type="text" name="namauser" class="form-control" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Username <span class="text-danger">*</span></label><input type="text" name="username" class="form-control" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">No HP</label><input type="text" name="nohp" class="form-control"></div>
<div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="3"></textarea></div>
<div class="col-md-6"><label class="form-label fw-semibold">Foto</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
</div>
<div class="mt-4 d-flex gap-2 justify-content-end">
<a href="index.php?module=user&action=index" class="btn btn-light border">Batal</a>
<button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
</div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
