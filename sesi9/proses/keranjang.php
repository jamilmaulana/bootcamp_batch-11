<?php
require_once __DIR__.'/fungsi.php';
checkPost();
function hasil($ok,$pesan){
    if(($_SERVER['HTTP_ACCEPT']??'')==='application/json'){
        header('Content-Type: application/json');
        echo json_encode(['ok'=>$ok,'pesan'=>$pesan,'jumlah'=>array_sum($_SESSION['cart'])]);
        exit;
    }
    redirect('keranjang.php',$pesan);
}
$id=(int)($_POST['id']??0);
$action=$_POST['action']??'';
$p=product($id);
if(!$p || $action==='remove'){
    unset($_SESSION['cart'][$id]);
    hasil($action==='remove',$action==='remove'?'Produk dikeluarkan dari keranjang.':'Produk tidak tersedia.');
}
$qty=filter_var($_POST['qty']??1,FILTER_VALIDATE_INT);
if($qty<1) hasil(false,'Jumlah minimal satu.');
if($action==='add') $qty+=($_SESSION['cart'][$id]??0);
if($qty>$p['quantity']) hasil(false,'Stok tidak cukup. Tersedia '.$p['quantity'].' buah.');
$_SESSION['cart'][$id]=$qty;
hasil(true,'Keranjang diperbarui.');
