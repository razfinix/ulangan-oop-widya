<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$obat = is_array($obat ?? null) ? $obat : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> alert-dismissible fade show py-2"><?= $e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Data Obat</h4></div>
<a href="index.php?module=obat&action=create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Obat</a>
</div>
<div class="card shadow-sm border-0"><div class="card-body"><div class="table-responsive">
<table class="table table-hover align-middle table-sm">
<thead class="table-light"><tr><th>No</th><th>Nama</th><th>Merk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($obat)): ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada data obat</td></tr>
<?php else: $no=1; foreach ($obat as $o): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e($o['namaobat']) ?></td>
<td><?= $e($o['namamerk'] ?? '') ?></td>
<td><?= $e($o['namakategori'] ?? '') ?></td>
<td>Rp <?= number_format((int)$o['harga'],0,',','.') ?></td>
<td><?= (int)$o['stok'] ?></td>
<td>
<a href="index.php?module=obat&action=show&id=<?= (int)$o['idobat'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
<a href="index.php?module=obat&action=edit&id=<?= (int)$o['idobat'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
<form action="index.php?module=obat&action=delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus obat?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idobat" value="<?= (int)$o['idobat'] ?>">
<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div></div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
