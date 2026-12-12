<?php
namespace App\Controllers;

use App\Models\Pasien;

class PasienController {
    private $model;

    public function __construct() {
        $this->model = new Pasien();
    }

    public function index() {
        $dataPasien = $this->model->getAll();
        require __DIR__ . '/../../views/pasien/index.php';
    }

    public function create() {
        require __DIR__ . '/../../views/pasien/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['nama'], $_POST['jenis_kelamin'], $_POST['alamat'], $_POST['no_hp']);
            header("Location: index.php");
            exit;
        }
    }

    public function edit($id) {
        $pasien = $this->model->getById($id);
        require __DIR__ . '/../../views/pasien/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['nama'], $_POST['jenis_kelamin'], $_POST['alamat'], $_POST['no_hp']);
            header("Location: index.php");
            exit;
        }
    }

    public function show($id) {
        $pasien = $this->model->getById($id);
        require __DIR__ . '/../../views/pasien/show.php';
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: index.php");
        exit;
    }
}
