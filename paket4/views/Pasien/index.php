<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$pasien = is_array($pasien ?? null) ? $pasien : [];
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
<div><h4 class="fw-bold mb-1">Data Pasien</h4><p class="text-muted mb-0">Kelola data pasien klinik</p></div>
<a href="index.php?module=pasien&action=create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pasien</a>
</div>
<div class="card shadow-sm border-0">
<div class="card-body">
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-light"><tr><th>No</th><th>Nama</th><th>No HP</th><th>Alamat</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($pasien)): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pasien.</td></tr>
<?php else: $no=1; foreach ($pasien as $p): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e($p['namapasien']) ?></td>
<td><?= $e($p['nohp'] ?? '-') ?></td>
<td><?= $e(mb_strimwidth($p['alamat'] ?? '-', 0, 40, '...')) ?></td>
<td>
<a href="index.php?module=pasien&action=show&id=<?= (int)$p['idpasien'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
<a href="index.php?module=pasien&action=edit&id=<?= (int)$p['idpasien'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
<form action="index.php?module=pasien&action=delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus pasien ini?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpasien" value="<?= (int)$p['idpasien'] ?>">
<button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div>
</div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
