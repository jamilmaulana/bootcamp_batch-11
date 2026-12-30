<?php
require_once __DIR__.'/../fungsi.php';
$id=(int)($_GET['id']??0);
$p=$id?product($id):[];
if($id && !$p) redirect('data_produk.php','Produk tidak ditemukan.');
$title=$id?'Edit produk':'Tambah produk';
$kategori = categories();
