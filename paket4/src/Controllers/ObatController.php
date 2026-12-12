<?php

namespace App\Controllers;

use App\Models\Obat;
use mysqli;

class ObatController
{
    private mysqli $conn;
    private Obat $obatModel;

    public function __construct(mysqli $conn, Obat $obatModel)
    {
        $this->conn = $conn;
        $this->obatModel = $obatModel;
    }

    public function index(): void
    {
        $obat = $this->obatModel->getAll();
        $statistik = $this->obatModel->getStatistics();
        $judul = 'Data Obat';
        $zona = 'user';
        require VIEW_PATH . 'Obat/index.php';
    }

    public function create(): void
    {
        $merk = $this->obatModel->getAllMerk();
        $kategori = $this->obatModel->getAllKategori();
        $judul = 'Tambah Obat';
        $zona = 'user';
        require VIEW_PATH . 'Obat/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namaobat = trim($_POST['namaobat'] ?? '');
        $harga = (int) ($_POST['harga'] ?? 0);
        $tanggalstok = $_POST['tanggalstok'] ?? null;
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($namaobat === '' || $idmerk <= 0 || $idkategori <= 0) {
            setFlash('danger', 'Data obat tidak lengkap.');
            header('Location: index.php?module=obat&action=create');
            exit;
        }

        $foto = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->obatModel->create($idmerk, $idkategori, $namaobat, $harga, $tanggalstok, $stok, $foto)) {
            setFlash('success', 'Obat berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan obat.');
        }

        header('Location: index.php?module=obat&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $obat = $this->obatModel->getById($id);

        if (!$obat) {
            setFlash('danger', 'Obat tidak ditemukan.');
            header('Location: index.php?module=obat&action=index');
            exit;
        }

        $judul = 'Detail Obat';
        $zona = 'user';
        require VIEW_PATH . 'Obat/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $obat = $this->obatModel->getById($id);

        if (!$obat) {
            setFlash('danger', 'Obat tidak ditemukan.');
            header('Location: index.php?module=obat&action=index');
            exit;
        }

        $merk = $this->obatModel->getAllMerk();
        $kategori = $this->obatModel->getAllKategori();
        $judul = 'Edit Obat';
        $zona = 'user';
        require VIEW_PATH . 'Obat/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idobat'] ?? 0);
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namaobat = trim($_POST['namaobat'] ?? '');
        $harga = (int) ($_POST['harga'] ?? 0);
        $tanggalstok = $_POST['tanggalstok'] ?? null;
        $stok = (int) ($_POST['stok'] ?? 0);

        $obat = $this->obatModel->getById($id);
        if (!$obat) {
            setFlash('danger', 'Obat tidak ditemukan.');
            header('Location: index.php?module=obat&action=index');
            exit;
        }

        $foto = $obat['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->obatModel->update($id, $idmerk, $idkategori, $namaobat, $harga, $tanggalstok, $stok, $foto)) {
            setFlash('success', 'Obat berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui obat.');
        }

        header('Location: index.php?module=obat&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idobat'] ?? 0);

        if ($this->obatModel->delete($id)) {
            setFlash('success', 'Obat berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus obat. Mungkin masih digunakan di detail kunjungan.');
        }

        header('Location: index.php?module=obat&action=index');
        exit;
    }

    private function uploadFoto(array $file): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed, true) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nama = 'obat_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $tujuan = BASE_PATH . '/assets/images/obat/' . $nama;

        if (move_uploaded_file($file['tmp_name'], $tujuan)) {
            return $nama;
        }

        return null;
    }
}
