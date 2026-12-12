<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$user = is_array($user ?? null) ? $user : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Edit User</h4><p class="text-muted mb-0">Perbarui data pengguna</p></div>
<a href="index.php?module=user&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4 mb-4">
<form method="POST" action="index.php?module=user&action=update" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="iduser" value="<?= (int)($user['iduser'] ?? 0) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Nama User <span class="text-danger">*</span></label><input type="text" name="namauser" class="form-control" value="<?= $e($user['namauser'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Username <span class="text-danger">*</span></label><input type="text" name="username" class="form-control" value="<?= $e($user['username'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">No HP</label><input type="text" name="nohp" class="form-control" value="<?= $e($user['nohp'] ?? '') ?>"></div>
<div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="3"><?= $e($user['alamat'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label fw-semibold">Foto Baru</label><input type="file" name="foto" class="form-control" accept="image/*"><?php if (!empty($user['foto'])): ?><small class="text-muted">Foto saat ini: <?= $e($user['foto']) ?></small><?php endif; ?></div>
</div>
<div class="mt-4 d-flex gap-2 justify-content-end">
<a href="index.php?module=user&action=index" class="btn btn-light border">Batal</a>
<button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
</div>
</form>
</div>
<div class="form-card p-4">
<h6 class="fw-bold mb-3">Ubah Password</h6>
<form method="POST" action="index.php?module=user&action=updatePassword">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="iduser" value="<?= (int)($user['iduser'] ?? 0) ?>">
<div class="row g-3 align-items-end">
<div class="col-md-6"><label class="form-label fw-semibold">Password Baru</label><input type="password" name="password" class="form-control" required></div>
<div class="col-md-3"><button type="submit" class="btn btn-warning"><i class="bi bi-key me-1"></i>Ubah Password</button></div>
</div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
