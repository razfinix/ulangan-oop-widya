<?php

namespace App\Controllers;

use App\Models\User;
use mysqli;

class AuthController
{
    private mysqli $conn;
    private User $userModel;

    public function __construct(mysqli $conn, User $userModel)
    {
        $this->conn = $conn;
        $this->userModel = $userModel;
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            verifyCsrfToken($token);

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                setFlash('danger', 'Username dan password wajib diisi.');
                header('Location: index.php?module=auth&action=login');
                exit;
            }

            $user = $this->userModel->getByUsername($username);

            if (!$user || !password_verify($password, $user['password'])) {
                setFlash('danger', 'Username atau password salah.');
                header('Location: index.php?module=auth&action=login');
                exit;
            }

            $_SESSION['iduser'] = (int) $user['iduser'];
            $_SESSION['namauser'] = $user['namauser'];
            $_SESSION['username'] = $user['username'];

            setFlash('success', 'Login berhasil. Selamat datang, ' . $user['namauser'] . '!');
            header('Location: index.php?module=dashboard&action=index');
            exit;
        }

        // GET → tampilkan form login
        $judul = 'Login';
        $zona = 'tamu';
        require VIEW_PATH . 'Auth/login.php';
    }

    public function logout(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        verifyCsrfToken($token);

        session_unset();
        session_destroy();

        header('Location: index.php?module=auth&action=login');
        exit;
    }
}
