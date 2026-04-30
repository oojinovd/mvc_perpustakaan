<?php
include_once "controllers/TransaksiController.php";
$controller = new TransaksiController();
$data = $controller->transaksi->getAll();
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="container">
<h2>Data Transaksi Buku</h2>
<a href="views/tambah.php" class="button">+ Tambah Transaksi</a>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($row=$data->fetch_assoc()){ ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $row['nama_peminjam']; ?></td>
<td><?= $row['judul']; ?></td>
<td><?= $row['tanggal_pinjam']; ?></td>
<td><?= $row['tanggal_kembali']; ?></td>
<td>
<a href="index.php?hapus=<?= $row['id']; ?>&buku=<?= $row['id_buku']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>
