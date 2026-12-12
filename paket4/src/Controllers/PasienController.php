<?php

namespace App\Controllers;

use App\Models\Pasien;
use mysqli;

class PasienController
{
    private mysqli $conn;
    private Pasien $pasienModel;

    public function __construct(mysqli $conn, Pasien $pasienModel)
    {
        $this->conn = $conn;
        $this->pasienModel = $pasienModel;
    }

    public function index(): void
    {
        $pasien = $this->pasienModel->getAll();
        $statistik = $this->pasienModel->getStatistics();
        $judul = 'Data Pasien';
        $zona = 'user';
        require VIEW_PATH . 'Pasien/index.php';
    }

    public function create(): void
    {
        $judul = 'Tambah Pasien';
        $zona = 'user';
        require VIEW_PATH . 'Pasien/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $namapasien = trim($_POST['namapasien'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '') ?: null;
        $alamat = trim($_POST['alamat'] ?? '') ?: null;

        if ($namapasien === '') {
            setFlash('danger', 'Nama pasien wajib diisi.');
            header('Location: index.php?module=pasien&action=create');
            exit;
        }

        $foto = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->pasienModel->create($namapasien, $nohp, $alamat, $foto)) {
            setFlash('success', 'Pasien berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan pasien.');
        }

        header('Location: index.php?module=pasien&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->getById($id);

        if (!$pasien) {
            setFlash('danger', 'Pasien tidak ditemukan.');
            header('Location: index.php?module=pasien&action=index');
            exit;
        }

        $riwayatKunjungan = $this->pasienModel->getRiwayatKunjungan($id);
        $riwayatPendaftaran = $this->pasienModel->getRiwayatPendaftaran($id);

        $judul = 'Detail Pasien';
        $zona = 'user';
        require VIEW_PATH . 'Pasien/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->getById($id);

        if (!$pasien) {
            setFlash('danger', 'Pasien tidak ditemukan.');
            header('Location: index.php?module=pasien&action=index');
            exit;
        }

        $judul = 'Edit Pasien';
        $zona = 'user';
        require VIEW_PATH . 'Pasien/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idpasien'] ?? 0);
        $namapasien = trim($_POST['namapasien'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '') ?: null;
        $alamat = trim($_POST['alamat'] ?? '') ?: null;

        $pasien = $this->pasienModel->getById($id);
        if (!$pasien) {
            setFlash('danger', 'Pasien tidak ditemukan.');
            header('Location: index.php?module=pasien&action=index');
            exit;
        }

        $foto = $pasien['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->pasienModel->update($id, $namapasien, $nohp, $alamat, $foto)) {
            setFlash('success', 'Pasien berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui pasien.');
        }

        header('Location: index.php?module=pasien&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idpasien'] ?? 0);

        if ($this->pasienModel->delete($id)) {
            setFlash('success', 'Pasien berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus pasien. Mungkin masih digunakan di data kunjungan.');
        }

        header('Location: index.php?module=pasien&action=index');
        exit;
    }

    private function uploadFoto(array $file): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed, true) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nama = 'pasien_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $tujuan = BASE_PATH . '/assets/images/pasien/' . $nama;

        if (move_uploaded_file($file['tmp_name'], $tujuan)) {
            return $nama;
        }

        return null;
    }
}
