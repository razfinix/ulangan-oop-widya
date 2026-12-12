<?php

namespace App\Controllers;

use App\Models\Dokter;
use mysqli;

class DokterController
{
    private mysqli $conn;
    private Dokter $dokterModel;

    public function __construct(mysqli $conn, Dokter $dokterModel)
    {
        $this->conn = $conn;
        $this->dokterModel = $dokterModel;
    }

    public function index(): void
    {
        $dokter = $this->dokterModel->getAll();
        $statistik = $this->dokterModel->getStatistics();
        $judul = 'Data Dokter';
        $zona = 'user';
        require VIEW_PATH . 'Dokter/index.php';
    }

    public function create(): void
    {
        $judul = 'Tambah Dokter';
        $zona = 'user';
        require VIEW_PATH . 'Dokter/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '') ?: null;
        $nohp = trim($_POST['nohp'] ?? '') ?: null;
        $alamat = trim($_POST['alamat'] ?? '') ?: null;

        if ($namadokter === '') {
            setFlash('danger', 'Nama dokter wajib diisi.');
            header('Location: index.php?module=dokter&action=create');
            exit;
        }

        $foto = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->dokterModel->create($namadokter, $spesialis, $nohp, $alamat, $foto)) {
            setFlash('success', 'Dokter berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan dokter.');
        }

        header('Location: index.php?module=dokter&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($id);

        if (!$dokter) {
            setFlash('danger', 'Dokter tidak ditemukan.');
            header('Location: index.php?module=dokter&action=index');
            exit;
        }

        $riwayatJadwal = $this->dokterModel->getRiwayatJadwal($id);
        $riwayatKunjungan = $this->dokterModel->getRiwayatKunjungan($id);

        $judul = 'Detail Dokter';
        $zona = 'user';
        require VIEW_PATH . 'Dokter/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($id);

        if (!$dokter) {
            setFlash('danger', 'Dokter tidak ditemukan.');
            header('Location: index.php?module=dokter&action=index');
            exit;
        }

        $judul = 'Edit Dokter';
        $zona = 'user';
        require VIEW_PATH . 'Dokter/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['iddokter'] ?? 0);
        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '') ?: null;
        $nohp = trim($_POST['nohp'] ?? '') ?: null;
        $alamat = trim($_POST['alamat'] ?? '') ?: null;

        $dokter = $this->dokterModel->getById($id);
        if (!$dokter) {
            setFlash('danger', 'Dokter tidak ditemukan.');
            header('Location: index.php?module=dokter&action=index');
            exit;
        }

        $foto = $dokter['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->dokterModel->update($id, $namadokter, $spesialis, $nohp, $alamat, $foto)) {
            setFlash('success', 'Dokter berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui dokter.');
        }

        header('Location: index.php?module=dokter&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['iddokter'] ?? 0);

        if ($this->dokterModel->delete($id)) {
            setFlash('success', 'Dokter berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus dokter. Mungkin masih digunakan di jadwal atau kunjungan.');
        }

        header('Location: index.php?module=dokter&action=index');
        exit;
    }

    private function uploadFoto(array $file): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed, true) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nama = 'dokter_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $tujuan = BASE_PATH . '/assets/images/dokter/' . $nama;

        if (move_uploaded_file($file['tmp_name'], $tujuan)) {
            return $nama;
        }

        return null;
    }
}
