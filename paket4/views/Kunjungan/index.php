<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$kunjungan = is_array($kunjungan ?? null) ? $kunjungan : [];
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
<div><h4 class="fw-bold mb-1">Data Kunjungan</h4></div>
<a href="index.php?module=kunjungan&action=create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat dari Pendaftaran</a>
</div>
<div class="card shadow-sm border-0"><div class="card-body"><div class="table-responsive">
<table class="table table-hover align-middle table-sm">
<thead class="table-light"><tr><th>No</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Total</th><th>Bayar</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($kunjungan)): ?><tr><td colspan="8" class="text-center text-muted py-4">Belum ada kunjungan</td></tr>
<?php else: $no=1; foreach ($kunjungan as $k): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e(date('d-m-Y', strtotime($k['tanggalkunjungan']??''))) ?></td>
<td><?= $e($k['namapasien']??'') ?></td>
<td><?= $e($k['namadokter']??'') ?></td>
<td>Rp <?= number_format((int)($k['totalkunjungan']??0),0,',','.') ?></td>
<td><span class="badge bg-<?= ($k['statuspembayaran']??'')==='Lunas'?'success':'danger' ?>"><?= $e($k['statuspembayaran']??'') ?></span></td>
<td><span class="badge bg-<?= ($k['statuskunjungan']??'')==='Selesai'?'success':'warning' ?>"><?= $e($k['statuskunjungan']??'') ?></span></td>
<td>
<a href="index.php?module=kunjungan&action=show&id=<?= (int)$k['idkunjungan'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
<?php if (($k['statuspembayaran']??'')==='Belum Bayar'): ?>
<a href="index.php?module=kunjungan&action=proses&id=<?= (int)$k['idkunjungan'] ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-cash"></i></a>
<?php endif; ?>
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
