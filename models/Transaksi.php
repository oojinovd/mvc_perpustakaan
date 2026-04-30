<?php
class Transaksi {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function getAll() {
        return $this->conn->query("SELECT t.*, b.judul 
        FROM transaksi t 
        LEFT JOIN buku b ON t.id_buku = b.id");
    }

    public function create($nama, $id_buku, $tgl_pinjam, $tgl_kembali) {
        $this->conn->query("UPDATE buku SET stok = stok - 1 WHERE id=$id_buku AND stok > 0");
        return $this->conn->query("INSERT INTO transaksi(nama_peminjam,id_buku,tanggal_pinjam,tanggal_kembali)
        VALUES('$nama','$id_buku','$tgl_pinjam','$tgl_kembali')");
    }

    public function delete($id, $id_buku) {
        $this->conn->query("UPDATE buku SET stok = stok + 1 WHERE id=$id_buku");
        return $this->conn->query("DELETE FROM transaksi WHERE id=$id");
    }
}
?>