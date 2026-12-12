<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3 py-2">
    <div class="container-fluid">
        <button class="btn btn-link text-dark d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="navbar-brand mb-0 h6 fw-bold text-primary">
            <i class="bi bi-hospital me-1"></i> Klinik Widya
        </span>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-muted small d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i>
                <?= htmlspecialchars($_SESSION['namauser'] ?? 'User') ?>
            </span>
            <form action="index.php?module=auth&action=logout" method="POST" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>
