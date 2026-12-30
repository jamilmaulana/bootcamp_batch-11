<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
try {
    $conn = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ecommerce_db;charset=utf8mb4','root','',[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES=>false
    ]);
} catch(PDOException $e) {
    exit('Periksa MySQL, impor SQL sesuai panduan dan cek pengaturan koneksi.php.');
}
$_SESSION['cart'] ??= [];
$_SESSION['token'] ??= bin2hex(random_bytes(24));
define('FOLDER_FOTO', dirname(__DIR__).'/assets/images/');
