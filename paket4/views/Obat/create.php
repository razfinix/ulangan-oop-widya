<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$merk = is_array($merk ?? null) ? $merk : [];
$kategori = is_array($kategori ?? null) ? $kategori : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.form-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Tambah Obat</h4>
<a href="index.php?module=obat&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="form-card p-4">
<form method="POST" action="index.php?module=obat&action=store" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Nama Obat <span class="text-danger">*</span></label><input type="text" name="namaobat" class="form-control" required></div>
<div class="col-md-3"><label class="form-label fw-semibold">Merk <span class="text-danger">*</span></label>
<select name="idmerk" class="form-select" required><option value="">-- Pilih --</option>
<?php foreach ($merk as $m): ?><option value="<?= (int)$m['idmerk'] ?>"><?= $e($m['namamerk']) ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-3"><label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
<select name="idkategori" class="form-select" required><option value="">-- Pilih --</option>
<?php foreach ($kategori as $k): ?><option value="<?= (int)$k['idkategori'] ?>"><?= $e($k['namakategori']) ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-3"><label class="form-label fw-semibold">Harga</label><input type="number" name="harga" class="form-control" value="0" min="0"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Stok</label><input type="number" name="stok" class="form-control" value="0" min="0"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Tanggal Stok</label><input type="date" name="tanggalstok" class="form-control" value="<?= date('Y-m-d') ?>"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Foto</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button></div>
</form>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
