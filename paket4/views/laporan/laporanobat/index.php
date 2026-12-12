<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$tahun = $tahun ?? date('Y');
$rows = $rows ?? [];
$ringkasanObat = $ringkasanObat ?? [];
$totalJenis = (int)($ringkasanObat['total_jenis_obat'] ?? 0);
$totalPemakaian = (int)($ringkasanObat['total_pemakaian'] ?? 0);
$totalNilai = (int)($ringkasanObat['total_nilai_obat'] ?? 0);
?>
<?php require VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}</style>
<div class="dashboard-layout">
<?php require VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<h4 class="fw-bold mb-3">Laporan Pemakaian Obat</h4>
<form method="GET" class="row g-2 mb-4">
<input type="hidden" name="module" value="laporan"><input type="hidden" name="action" value="laporanobat">
<div class="col-auto"><input type="number" name="tahun" class="form-control" value="<?= (int)$tahun ?>" min="2000" max="2100"></div>
<div class="col-auto"><button class="btn btn-primary">Tampilkan</button>
<a href="index.php?module=laporan&action=cetaklaporanobat&tahun=<?= (int)$tahun ?>" target="_blank" class="btn btn-success">Cetak</a></div>
</form>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Jenis Obat</small><h3><?= $totalJenis ?></h3></div></div>
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Total Pemakaian</small><h3><?= number_format($totalPemakaian,0,',','.') ?></h3></div></div>
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Total Nilai</small><h5>Rp <?= number_format($totalNilai,0,',','.') ?></h5></div></div>
</div>
<div class="card"><div class="card-body table-responsive">
<table class="table table-bordered table-sm">
<thead class="table-primary"><tr><th>No</th><th>Obat</th><th>Merk</th><th>Kategori</th><th>Pemakaian</th><th>Nilai</th></tr></thead>
<tbody>
<?php if (empty($rows)): ?><tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>
<?php else: $no=1; foreach ($rows as $r): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $e($r['namaobat']??'') ?></td>
<td><?= $e($r['namamerk']??'') ?></td>
<td><?= $e($r['namakategori']??'') ?></td>
<td><?= number_format((int)($r['totaljumlah']??0),0,',','.') ?></td>
<td>Rp <?= number_format((int)($r['totalnilai']??0),0,',','.') ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
</div>
<?php require VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require VIEW_PATH . 'component/footerjs.php'; ?>
