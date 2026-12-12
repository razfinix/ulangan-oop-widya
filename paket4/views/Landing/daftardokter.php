<?php
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$dokter = is_array($dokter ?? null) ? $dokter : [];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dokter | Klinik Widya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-hospital me-2"></i>Klinik Widya</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php?module=landing&action=home">Beranda</a>
                <a class="nav-link active" href="index.php?module=landing&action=daftardokter">Dokter</a>
                <a class="nav-link" href="index.php?module=landing&action=daftarobat">Obat</a>
                <a class="nav-link" href="index.php?module=auth&action=login">Login</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h3 class="fw-bold mb-4">Daftar Dokter</h3>
        <div class="row g-4">
            <?php if (empty($dokter)): ?><div class="col-12 text-center text-muted">Belum ada data dokter.</div>
                <?php else: foreach ($dokter as $d): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body text-center">
                                <i class="bi bi-person-circle text-primary" style="font-size:3rem"></i>
                                <h5 class="fw-bold mt-2"><?= $e($d['namadokter']) ?></h5>
                                <p class="text-muted mb-2"><?= $e($d['spesialis'] ?? 'Umum') ?></p>
                                <a href="index.php?module=landing&action=detildokter&id=<?= (int)$d['iddokter'] ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
            <?php endforeach;
            endif; ?>
        </div>
    </div>
    <footer class="bg-dark text-white py-3 text-center"><small>&copy; <?= date('Y') ?> Klinik Widya</small></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
