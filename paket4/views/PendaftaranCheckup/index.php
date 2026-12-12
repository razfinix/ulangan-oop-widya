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
<?php if ($flash): ?><div class="alert alert-<?= $e($flash['type']) ?> alert-dismissible fade show py-2"><?= $e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-1">Pendaftaran Checkup</h4></div>
<a href="index.php?module=pendaftarancheckup&action=create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>
<div class="card shadow-sm border-0"><div class="card-body"><div class="table-responsive">
<table class="table table-hover align-middle table-sm">
<thead class="table-light"><tr><th>No</th><th>Pasien</th><th>Dokter</th><th>Tgl Periksa</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($pendaftaran)): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada pendaftaran</td></tr>
<?php else: $no=1; foreach ($pendaftaran as $p): 
$statusClass = match($p['status']??'') { 'Menunggu'=>'warning', 'Disetujui'=>'success', 'Ditolak'=>'danger', default=>'secondary' };
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e($p['namapasien']??'') ?></td>
<td><?= $e($p['namadokter']??'') ?></td>
<td><?= $e(date('d-m-Y', strtotime($p['tanggalperiksa']??''))) ?></td>
<td><span class="badge bg-<?= $statusClass ?>"><?= $e($p['status']??'') ?></span></td>
<td>
<a href="index.php?module=pendaftarancheckup&action=show&id=<?= (int)$p['idpendaftaran'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
<?php if (($p['status']??'')==='Menunggu'): ?>
<a href="index.php?module=pendaftarancheckup&action=edit&id=<?= (int)$p['idpendaftaran'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
<form action="index.php?module=pendaftarancheckup&action=approve" method="POST" class="d-inline" onsubmit="return confirm('Setujui pendaftaran?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpendaftaran" value="<?= (int)$p['idpendaftaran'] ?>">
<button class="btn btn-sm btn-outline-success"><i class="bi bi-check"></i></button>
</form>
<form action="index.php?module=pendaftarancheckup&action=reject" method="POST" class="d-inline" onsubmit="return confirm('Tolak pendaftaran?')">
<input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
<input type="hidden" name="idpendaftaran" value="<?= (int)$p['idpendaftaran'] ?>">
<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button>
</form>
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
