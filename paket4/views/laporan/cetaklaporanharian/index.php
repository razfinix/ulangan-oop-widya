<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$tanggal = $tanggal ?? date('Y-m-d');
$rows = $rows ?? [];
$ringkasan = $ringkasan ?? [];
$totalKunjungan = (int)($ringkasan['total_kunjungan'] ?? 0);
$totalBiaya = (int)($ringkasan['total_pendapatan'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Cetak Laporan Harian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>@media print{.no-print{display:none!important}}</style></head>
<body class="p-4">
<div class="no-print mb-3 text-end">
<button onclick="window.print()" class="btn btn-primary btn-sm">Cetak</button>
<button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
</div>
<div class="text-center border-bottom border-dark pb-2 mb-3">
<h4 class="fw-bold mb-0">KLINIK AHMADI</h4>
<p class="mb-0 small">Laporan Kunjungan Harian</p>
</div>
<p class="text-center">Tanggal: <strong><?= date('d F Y', strtotime($tanggal)) ?></strong></p>
<table class="table table-bordered table-sm">
<thead><tr><th>No</th><th>Pasien</th><th>Dokter</th><th>Total</th><th>Status</th></tr></thead>
<tbody>
<?php if (empty($rows)): ?><tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
<?php else: $no=1; foreach ($rows as $r): ?>
<tr><td><?= $no++ ?></td><td><?= $e($r['namapasien']??'') ?></td><td><?= $e($r['namadokter']??'') ?></td>
<td>Rp <?= number_format((int)($r['totalkunjungan']??0),0,',','.') ?></td><td><?= $e($r['statuspembayaran']??'') ?></td></tr>
<?php endforeach; endif; ?>
</tbody>
<?php if ($totalKunjungan > 0): ?>
<tfoot><tr><th colspan="3" class="text-end">TOTAL</th><th>Rp <?= number_format($totalBiaya,0,',','.') ?></th><th></th></tr></tfoot>
<?php endif; ?>
</table>
<p class="mt-4 text-end small">Dicetak: <?= date('d-m-Y') ?></p>
</body></html>
