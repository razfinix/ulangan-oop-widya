<?php

namespace App\Controllers;

use App\Models\Kategori;
use mysqli;

class KategoriController
{
    private mysqli $conn;
    private Kategori $kategoriModel;

    public function __construct(mysqli $conn, Kategori $kategoriModel)
    {
        $this->conn = $conn;
        $this->kategoriModel = $kategoriModel;
    }

    public function index(): void
    {
        $kategori = $this->kategoriModel->getAll();
        $statistik = $this->kategoriModel->getStatistics();
        $judul = 'Data Kategori';
        $zona = 'user';
        require VIEW_PATH . 'Kategori/index.php';
    }

    public function create(): void
    {
        $judul = 'Tambah Kategori';
        $zona = 'user';
        require VIEW_PATH . 'Kategori/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $namakategori = trim($_POST['namakategori'] ?? '');

        if ($namakategori === '') {
            setFlash('danger', 'Nama kategori wajib diisi.');
            header('Location: index.php?module=kategori&action=create');
            exit;
        }

        if ($this->kategoriModel->create($namakategori)) {
            setFlash('success', 'Kategori berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan kategori.');
        }

        header('Location: index.php?module=kategori&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategoriModel->getById($id);

        if (!$kategori) {
            setFlash('danger', 'Kategori tidak ditemukan.');
            header('Location: index.php?module=kategori&action=index');
            exit;
        }

        $obat = $this->kategoriModel->getObatByKategori($id);
        $judul = 'Detail Kategori';
        $zona = 'user';
        require VIEW_PATH . 'Kategori/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategoriModel->getById($id);

        if (!$kategori) {
            setFlash('danger', 'Kategori tidak ditemukan.');
            header('Location: index.php?module=kategori&action=index');
            exit;
        }

        $judul = 'Edit Kategori';
        $zona = 'user';
        require VIEW_PATH . 'Kategori/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idkategori'] ?? 0);
        $namakategori = trim($_POST['namakategori'] ?? '');

        if ($this->kategoriModel->update($id, $namakategori)) {
            setFlash('success', 'Kategori berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui kategori.');
        }

        header('Location: index.php?module=kategori&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idkategori'] ?? 0);

        if ($this->kategoriModel->delete($id)) {
            setFlash('success', 'Kategori berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus kategori. Mungkin masih digunakan oleh obat.');
        }

        header('Location: index.php?module=kategori&action=index');
        exit;
    }
}
