<?php
include_once "controllers/TransaksiController.php";
$controller = new TransaksiController();

if(isset($_GET['hapus'])){
    $controller->transaksi->delete($_GET['hapus'], $_GET['buku']);
    header("Location: index.php");
}

include_once "views/list.php";
?>