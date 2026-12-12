<?php

namespace App\Controllers;

use App\Models\Merk;
use mysqli;

class MerkController
{
    private mysqli $conn;
    private Merk $merkModel;

    public function __construct(mysqli $conn, Merk $merkModel)
    {
        $this->conn = $conn;
        $this->merkModel = $merkModel;
    }

    public function index(): void
    {
        $merk = $this->merkModel->getAll();
        $statistik = $this->merkModel->getStatistics();
        $judul = 'Data Merk';
        $zona = 'user';
        require VIEW_PATH . 'Merk/index.php';
    }

    public function create(): void
    {
        $judul = 'Tambah Merk';
        $zona = 'user';
        require VIEW_PATH . 'Merk/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $namamerk = trim($_POST['namamerk'] ?? '');

        if ($namamerk === '') {
            setFlash('danger', 'Nama merk wajib diisi.');
            header('Location: index.php?module=merk&action=create');
            exit;
        }

        if ($this->merkModel->create($namamerk)) {
            setFlash('success', 'Merk berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan merk.');
        }

        header('Location: index.php?module=merk&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $merk = $this->merkModel->getById($id);

        if (!$merk) {
            setFlash('danger', 'Merk tidak ditemukan.');
            header('Location: index.php?module=merk&action=index');
            exit;
        }

        $obat = $this->merkModel->getObatByMerk($id);
        $judul = 'Detail Merk';
        $zona = 'user';
        require VIEW_PATH . 'Merk/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $merk = $this->merkModel->getById($id);

        if (!$merk) {
            setFlash('danger', 'Merk tidak ditemukan.');
            header('Location: index.php?module=merk&action=index');
            exit;
        }

        $judul = 'Edit Merk';
        $zona = 'user';
        require VIEW_PATH . 'Merk/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idmerk'] ?? 0);
        $namamerk = trim($_POST['namamerk'] ?? '');

        if ($this->merkModel->update($id, $namamerk)) {
            setFlash('success', 'Merk berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui merk.');
        }

        header('Location: index.php?module=merk&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['idmerk'] ?? 0);

        if ($this->merkModel->delete($id)) {
            setFlash('success', 'Merk berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus merk. Mungkin masih digunakan oleh obat.');
        }

        header('Location: index.php?module=merk&action=index');
        exit;
    }
}
