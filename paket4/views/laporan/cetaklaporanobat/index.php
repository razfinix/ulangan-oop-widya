<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$tahun = $tahun ?? date('Y');
$rows = $rows ?? [];
$ringkasanObat = $ringkasanObat ?? [];
$totalNilai = (int)($ringkasanObat['total_nilai_obat'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Cetak Laporan Obat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>@media print{.no-print{display:none!important}}</style></head>
<body class="p-4">
<div class="no-print mb-3 text-end"><button onclick="window.print()" class="btn btn-primary btn-sm">Cetak</button></div>
<div class="text-center border-bottom border-dark pb-2 mb-3"><h4 class="fw-bold">KLINIK AHMADI</h4><p class="mb-0">Laporan Pemakaian Obat Tahun <?= (int)$tahun ?></p></div>
<table class="table table-bordered table-sm">
<thead><tr><th>No</th><th>Obat</th><th>Merk</th><th>Pemakaian</th><th>Nilai</th></tr></thead>
<tbody>
<?php if (empty($rows)): ?><tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
<?php else: $no=1; foreach ($rows as $r): ?>
<tr><td><?= $no++ ?></td><td><?= $e($r['namaobat']??'') ?></td><td><?= $e($r['namamerk']??'') ?></td>
<td><?= number_format((int)($r['totaljumlah']??0),0,',','.') ?></td>
<td>Rp <?= number_format((int)($r['totalnilai']??0),0,',','.') ?></td></tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</body></html>
