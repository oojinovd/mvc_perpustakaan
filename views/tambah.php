<?php
include_once "../controllers/TransaksiController.php";
$controller = new TransaksiController();
$buku = $controller->buku->getAll();

if(isset($_POST['simpan'])){
    $controller->transaksi->create(
        $_POST['nama'],
        $_POST['id_buku'],
        $_POST['tgl_pinjam'],
        $_POST['tgl_kembali']
    );
    header("Location: ../index.php");
}
?>
<link rel="stylesheet" href="../assets/css/style.css">
<div class="container">
<h2>Tambah Transaksi</h2>

<form method="POST">
<label>Nama:</label>
<input type="text" name="nama">

<label>Buku:</label>
<select name="id_buku">
<?php while($b=$buku->fetch_assoc()){ ?>
<option value="<?= $b['id']; ?>">
<?= $b['judul']; ?> (stok: <?= $b['stok']; ?>)
</option>
<?php } ?>
</select>

<label>Tanggal Pinjam:</label>
<input type="date" name="tgl_pinjam">

<label>Tanggal Kembali:</label>
<input type="date" name="tgl_kembali">

<button type="submit" name="simpan">Simpan</button>
</form>
</div>
