<?php
namespace App\Models;

class Pasien {
    private $conn;

    public function __construct() {
        $this->conn = require __DIR__ . '/../../koneksi.php';
    }

    public function getAll() {
        $sql = "SELECT * FROM pasien ORDER BY id DESC";
        return mysqli_query($this->conn, $sql);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pasien WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nama, $jk, $alamat, $no_hp) {
        $stmt = $this->conn->prepare("INSERT INTO pasien (nama, jenis_kelamin, alamat, no_hp) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $jk, $alamat, $no_hp);
        return $stmt->execute();
    }

    public function update($id, $nama, $jk, $alamat, $no_hp) {
        $stmt = $this->conn->prepare("UPDATE pasien SET nama = ?, jenis_kelamin = ?, alamat = ?, no_hp = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama, $jk, $alamat, $no_hp, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pasien WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
