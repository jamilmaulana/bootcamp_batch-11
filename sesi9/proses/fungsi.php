<?php
require_once __DIR__.'/../config/koneksi.php';

function queryDB($sql,$data=[]){
    global $conn;
    $stmt=$conn->prepare($sql);
    $stmt->execute($data);
    return $stmt;
}
function h($value){ return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8'); }
function rp($price){ return 'Rp'.number_format($price,round($price,2)==round($price)?0:2,',','.'); }
function token(){ echo '<input type="hidden" name="token" value="'.$_SESSION['token'].'">'; }
function redirect($url,$message=''){
    $_SESSION['info']=$message;
    header('Location: ../tampilan/'.$url, true,303);
    exit;
}
function checkPost(){
    if($_SERVER['REQUEST_METHOD']!=='POST' || !hash_equals($_SESSION['token'],$_POST['token']??'')) exit('Muat ulang halaman dan coba lagi.');
}
function product($id){
    return queryDB('SELECT * FROM products WHERE id=?',[$id])->fetch();
}
function categories(){ return queryDB('SELECT * FROM category ORDER BY id')->fetchAll(); }
// Keranjang hanya menyimpan ID dan jumlah. Harga selalu dibaca dari database.
function cartRows(){
    $rows=[];
    foreach($_SESSION['cart'] as $id=>$qty){
        $p=product($id);
        if(!$p){ unset($_SESSION['cart'][$id]); continue; }
        $p['qty']=$qty;
        $p['subtotal']=$qty*$p['price'];
        $rows[]=$p;
    }
    return $rows;
}
function photo($name){
    if($name==="1798449915_cek.png") return "rog.jpg"; // Gambar sesi 8 berupa tangkapan layar.
    $name=basename((string)$name);
    return is_file(FOLDER_FOTO.$name)?rawurlencode($name):'kosong.svg';
}

// Foto tambahan disimpan dengan awalan ID produk, tanpa mengubah tabel lama.
function fotoTambahan($id){
    return glob(FOLDER_FOTO.'galeri_'.(int)$id.'_*.*') ?: [];
}
