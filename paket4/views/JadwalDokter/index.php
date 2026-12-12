<?php
$flash = getFlash();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$jadwal = is_array($jadwal ?? null) ? $jadwal : [];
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
<div><h4 class="fw-bold mb-1">Jadwal Dokter</h4></div>
<a href="index.php?module=jadwaldokter&action=create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Jadwal</a>
</div>
<div class="card shadow-sm border-0"><div class="card-body"><div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-light"><tr><th>No</th><th>Dokter</th><th>Spesialis</th><th>Hari</th><th>Jam</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($jadwal)): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal</td></tr>
<?php else: $no=1; foreach ($jadwal as $j): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e($j['namadokter'] ?? '') ?></td>
<td><?= $e($j['spesialis'] ?? '-') ?></td>
<td><?= $e($j['haripraktik'] ?? '') ?></td>
<td><?= $e(substr($j['jam_mulai']??'',0,5)) ?> - <?= $e(substr($j['jam_selesai']??'',0,5)) ?></td>
<td>
<a href="index.php?module=jadwaldokter&action=edit&id=<?= (int)$j['idjadwal'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
<form action="index.php?module=jadwaldokter&action=delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idjadwal" value="<?= (int)$j['idjadwal'] ?>">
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
