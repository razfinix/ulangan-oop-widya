<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$tanggal = $tanggal ?? date('Y-m-d');
$rows = $rows ?? [];
$ringkasan = $ringkasan ?? [];
$totalKunjungan = (int)($ringkasan['total_kunjungan'] ?? 0);
$totalBiaya = (int)($ringkasan['total_pendapatan'] ?? 0);
$totalLunas = (int)($ringkasan['kunjungan_lunas'] ?? 0);
?>
<?php require VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}</style>
<div class="dashboard-layout">
<?php require VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<h4 class="fw-bold mb-3">Laporan Harian</h4>
<form method="GET" class="row g-2 mb-4">
<input type="hidden" name="module" value="laporan"><input type="hidden" name="action" value="laporanharian">
<div class="col-auto"><input type="date" name="tanggal" class="form-control" value="<?= $e($tanggal) ?>"></div>
<div class="col-auto"><button class="btn btn-primary">Tampilkan</button>
<a href="index.php?module=laporan&action=cetaklaporanharian&tanggal=<?= urlencode($tanggal) ?>" target="_blank" class="btn btn-danger">Cetak</a></div>
</form>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Total Kunjungan</small><h3><?= $totalKunjungan ?></h3></div></div>
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Total Biaya</small><h5>Rp <?= number_format($totalBiaya,0,',','.') ?></h5></div></div>
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Lunas</small><h3><?= $totalLunas ?></h3></div></div>
</div>
<div class="card"><div class="card-body table-responsive">
<table class="table table-bordered table-sm">
<thead class="table-primary"><tr><th>No</th><th>Pasien</th><th>Dokter</th><th>Total</th><th>Bayar</th><th>Status</th></tr></thead>
<tbody>
<?php if (empty($rows)): ?><tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>
<?php else: $no=1; foreach ($rows as $r): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e($r['namapasien']??'') ?></td>
<td><?= $e($r['namadokter']??'') ?></td>
<td>Rp <?= number_format((int)($r['totalkunjungan']??0),0,',','.') ?></td>
<td><?= $e($r['statuspembayaran']??'') ?></td>
<td><?= $e($r['statuskunjungan']??'') ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
</div>
<?php require VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require VIEW_PATH . 'component/footerjs.php'; ?>
