<?php

namespace App\Controllers;

use App\Models\User;
use mysqli;

class UserController
{
    private mysqli $conn;
    private User $userModel;

    public function __construct(mysqli $conn, User $userModel)
    {
        $this->conn = $conn;
        $this->userModel = $userModel;
    }

    public function index(): void
    {
        $users = $this->userModel->getAll();
        $statistik = $this->userModel->getStatistics();
        $judul = 'Data User';
        $zona = 'user';
        require VIEW_PATH . 'User/index.php';
    }

    public function create(): void
    {
        $judul = 'Tambah User';
        $zona = 'user';
        require VIEW_PATH . 'User/create.php';
    }

    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $nohp = trim($_POST['nohp'] ?? '') ?: null;
        $alamat = trim($_POST['alamat'] ?? '') ?: null;

        if ($namauser === '' || $username === '' || $password === '') {
            setFlash('danger', 'Nama, username, dan password wajib diisi.');
            header('Location: index.php?module=user&action=create');
            exit;
        }

        if ($this->userModel->usernameExists($username)) {
            setFlash('danger', 'Username sudah digunakan.');
            header('Location: index.php?module=user&action=create');
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $foto = null;

        // Handle upload foto jika ada
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->userModel->create($namauser, $username, $hash, $nohp, $alamat, $foto)) {
            setFlash('success', 'User berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan user.');
        }

        header('Location: index.php?module=user&action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->getById($id);

        if (!$user) {
            setFlash('danger', 'User tidak ditemukan.');
            header('Location: index.php?module=user&action=index');
            exit;
        }

        $judul = 'Detail User';
        $zona = 'user';
        require VIEW_PATH . 'User/show.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->getById($id);

        if (!$user) {
            setFlash('danger', 'User tidak ditemukan.');
            header('Location: index.php?module=user&action=index');
            exit;
        }

        $judul = 'Edit User';
        $zona = 'user';
        require VIEW_PATH . 'User/edit.php';
    }

    public function update(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['iduser'] ?? 0);
        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '') ?: null;
        $alamat = trim($_POST['alamat'] ?? '') ?: null;

        $user = $this->userModel->getById($id);
        if (!$user) {
            setFlash('danger', 'User tidak ditemukan.');
            header('Location: index.php?module=user&action=index');
            exit;
        }

        if ($this->userModel->usernameExists($username, $id)) {
            setFlash('danger', 'Username sudah digunakan.');
            header('Location: index.php?module=user&action=edit&id=' . $id);
            exit;
        }

        $foto = $user['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->uploadFoto($_FILES['foto']);
        }

        if ($this->userModel->update($id, $namauser, $username, $nohp, $alamat, $foto)) {
            setFlash('success', 'User berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui user.');
        }

        header('Location: index.php?module=user&action=index');
        exit;
    }

    public function updatePassword(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['iduser'] ?? 0);
        $password = $_POST['password'] ?? '';

        if ($password === '') {
            setFlash('danger', 'Password baru wajib diisi.');
            header('Location: index.php?module=user&action=edit&id=' . $id);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($this->userModel->updatePassword($id, $hash)) {
            setFlash('success', 'Password berhasil diubah.');
        } else {
            setFlash('danger', 'Gagal mengubah password.');
        }

        header('Location: index.php?module=user&action=index');
        exit;
    }

    public function delete(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        $id = (int) ($_POST['iduser'] ?? 0);

        if ($this->userModel->delete($id)) {
            setFlash('success', 'User berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus user. Mungkin masih digunakan di data kunjungan.');
        }

        header('Location: index.php?module=user&action=index');
        exit;
    }

    private function uploadFoto(array $file): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed, true) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nama = 'user_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $tujuan = BASE_PATH . '/assets/images/user/' . $nama;

        if (move_uploaded_file($file['tmp_name'], $tujuan)) {
            return $nama;
        }

        return null;
    }
}
