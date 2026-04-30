<?php
include_once dirname(__DIR__)."/config/Database.php";
include_once dirname(__DIR__)."/models/Transaksi.php";
include_once dirname(__DIR__)."/models/Buku.php";

class TransaksiController {
    public $transaksi;
    public $buku;

    public function __construct() {
        $db = (new Database())->connect();
        $this->transaksi = new Transaksi($db);
        $this->buku = new Buku($db);
    }
}
?>