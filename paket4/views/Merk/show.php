<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$merk = is_array($merk ?? null) ? $merk : [];
$obat = is_array($obat ?? null) ? $obat : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Detail Merk: <?= $e($merk['namamerk'] ?? '') ?></h4></div>
<div class="d-flex gap-2">
<a href="index.php?module=merk&action=edit&id=<?= (int)($merk['idmerk'] ?? 0) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
<a href="index.php?module=merk&action=index" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
</div>
</div>
<div class="detail-card p-4">
<p><strong>Jumlah Obat:</strong> <?= (int)($merk['jumlahobat'] ?? 0) ?></p>
</div>
<div class="detail-card p-4">
<h6 class="fw-bold mb-3">Daftar Obat</h6>
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>Nama Obat</th><th>Harga</th><th>Stok</th></tr></thead>
<tbody>
<?php if (empty($obat)): ?><tr><td colspan="3" class="text-center text-muted">Belum ada obat</td></tr>
<?php else: foreach ($obat as $o): ?>
<tr><td><?= $e($o['namaobat']) ?></td><td>Rp <?= number_format((int)$o['harga'],0,',','.') ?></td><td><?= (int)$o['stok'] ?></td></tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
