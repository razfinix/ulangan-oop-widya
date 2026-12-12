<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
$obat = is_array($obat ?? null) ? $obat : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}.detail-card{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05)}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4">
<h4 class="fw-bold">Detail Obat</h4>
<div class="d-flex gap-2">
<a href="index.php?module=obat&action=edit&id=<?= (int)($obat['idobat']??0) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
<a href="index.php?module=obat&action=index" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
</div>
</div>
<div class="detail-card p-4">
<div class="row">
<div class="col-md-3 text-center">
<?php if (!empty($obat['foto'])): ?><img src="assets/images/obat/<?= $e($obat['foto']) ?>" class="img-fluid rounded" style="max-height:160px"><?php else: ?><i class="bi bi-capsule text-secondary" style="font-size:4rem"></i><?php endif; ?>
</div>
<div class="col-md-9">
<table class="table table-borderless">
<tr><th width="140">Nama</th><td class="fw-semibold"><?= $e($obat['namaobat']??'') ?></td></tr>
<tr><th>Merk</th><td><?= $e($obat['namamerk']??'') ?></td></tr>
<tr><th>Kategori</th><td><?= $e($obat['namakategori']??'') ?></td></tr>
<tr><th>Harga</th><td>Rp <?= number_format((int)($obat['harga']??0),0,',','.') ?></td></tr>
<tr><th>Stok</th><td><?= (int)($obat['stok']??0) ?></td></tr>
<tr><th>Tanggal Stok</th><td><?= $e($obat['tanggalstok']??'-') ?></td></tr>
</table>
</div>
</div>
</div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
