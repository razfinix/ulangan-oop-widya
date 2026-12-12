<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$tahun = $tahun ?? date('Y');
$rows = $rows ?? [];
$ringkasan = $ringkasan ?? [];
$rekapBulanan = $rekapBulanan ?? [];
$totalKunjungan = (int)($ringkasan['total_kunjungan'] ?? 0);
$totalBiaya = (int)($ringkasan['total_pendapatan'] ?? 0);
$namaBulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
?>
<?php require VIEW_PATH . 'component/header.php'; ?>
<style>body{background:#f4f6f9}.dashboard-layout{display:flex;min-height:100vh}.dashboard-main{flex:1;display:flex;flex-direction:column}.dashboard-content{flex:1;padding:22px}</style>
<div class="dashboard-layout">
<?php require VIEW_PATH . 'component/user/sidebar.php'; ?>
<div class="dashboard-main">
<?php require VIEW_PATH . 'component/user/navbar.php'; ?>
<div class="dashboard-content">
<h4 class="fw-bold mb-3">Laporan Tahunan</h4>
<form method="GET" class="row g-2 mb-4">
<input type="hidden" name="module" value="laporan"><input type="hidden" name="action" value="laporantahunan">
<div class="col-auto"><input type="number" name="tahun" class="form-control" value="<?= (int)$tahun ?>" min="2000" max="2100"></div>
<div class="col-auto"><button class="btn btn-primary">Tampilkan</button>
<a href="index.php?module=laporan&action=cetaklaporantahunan&tahun=<?= (int)$tahun ?>" target="_blank" class="btn btn-danger">Cetak</a></div>
</form>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Total Kunjungan</small><h3><?= $totalKunjungan ?></h3></div></div>
<div class="col-md-4"><div class="card p-3"><small class="text-muted">Total Biaya</small><h5>Rp <?= number_format($totalBiaya,0,',','.') ?></h5></div></div>
</div>
<div class="card mb-4"><div class="card-header fw-bold">Rekap Per Bulan</div><div class="card-body table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-primary"><tr><th>Bulan</th><th>Jumlah</th><th>Total Biaya</th></tr></thead>
<tbody>
<?php for ($i=1;$i<=12;$i++): ?>
<tr><td><?= $namaBulan[$i] ?></td>
<td><?= (int)($rekapBulanan[$i]['jumlahkunjungan']??0) ?></td>
<td>Rp <?= number_format((int)($rekapBulanan[$i]['totalbiaya']??0),0,',','.') ?></td></tr>
<?php endfor; ?>
</tbody>
</table>
</div></div>
</div>
<?php require VIEW_PATH . 'component/user/footer.php'; ?>
</div></div>
<?php require VIEW_PATH . 'component/footerjs.php'; ?>
