<?php
require_once __DIR__.'/../fungsi.php';
$p=product((int)($_GET['id']??0));
if(!$p) redirect('katalog.php','Produk sudah tidak tersedia.');
$title=$p['name'];
