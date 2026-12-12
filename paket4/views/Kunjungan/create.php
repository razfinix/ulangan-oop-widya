<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$pendaftaran = is_array($pendaftaran ?? null) ? $pendaftaran : [];
?>
<?php require_once VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}</style>
<div class="dashboard-layout">
<?php require_once VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require_once VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<div class="d-flex justify-content-between mb-4"><h4 class="fw-bold">Buat Kunjungan dari Pendaftaran Disetujui</h4>
<a href="index.php?module=kunjungan&action=index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a></div>
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> py-2"><?= $e($flash['message']) ?></div><?php endif; ?>
<div class="card shadow-sm border-0"><div class="card-body">
<?php if (empty($pendaftaran)): ?>
<div class="text-center text-muted py-5">Tidak ada pendaftaran yang sudah disetujui dan belum diproses.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-light"><tr><th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Keluhan</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($pendaftaran as $p): ?>
<tr>
<td><?= $e($p['namapasien']??'') ?></td>
<td><?= $e($p['namadokter']??'') ?> (<?= $e($p['spesialis']??'') ?>)</td>
<td><?= $e(date('d-m-Y', strtotime($p['tanggalperiksa']??''))) ?></td>
<td><?= $e(mb_strimwidth($p['keluhan']??'',0,40,'...')) ?></td>
<td>
<form method="POST" action="index.php?module=kunjungan&action=store">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpendaftaran" value="<?= (int)$p['idpendaftaran'] ?>">
<button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Buat kunjungan dari pendaftaran ini?')">
<i class="bi bi-check-lg me-1"></i>Proses
</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</div></div>
</div>
<?php require_once VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
