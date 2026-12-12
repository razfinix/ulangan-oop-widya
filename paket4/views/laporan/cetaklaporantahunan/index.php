<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$tahun = $tahun ?? date('Y');
$rows = $rows ?? [];
$ringkasan = $ringkasan ?? [];
$rekapBulanan = $rekapBulanan ?? [];
$totalBiaya = (int)($ringkasan['total_pendapatan'] ?? 0);
$namaBulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Cetak Laporan Tahunan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>@media print{.no-print{display:none!important}}</style></head>
<body class="p-4">
<div class="no-print mb-3 text-end"><button onclick="window.print()" class="btn btn-primary btn-sm">Cetak</button></div>
<div class="text-center border-bottom border-dark pb-2 mb-3"><h4 class="fw-bold">KLINIK AHMADI</h4><p class="mb-0">Laporan Kunjungan Tahunan <?= (int)$tahun ?></p></div>
<table class="table table-bordered table-sm mb-4">
<thead><tr><th>Bulan</th><th>Jumlah</th><th>Total</th></tr></thead>
<tbody>
<?php for ($i=1;$i<=12;$i++): ?>
<tr><td><?= $namaBulan[$i] ?></td><td><?= (int)($rekapBulanan[$i]['jumlahkunjungan']??0) ?></td>
<td>Rp <?= number_format((int)($rekapBulanan[$i]['totalbiaya']??0),0,',','.') ?></td></tr>
<?php endfor; ?>
</tbody>
</table>
</body></html>
