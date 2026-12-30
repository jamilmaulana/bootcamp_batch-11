<?php
require_once __DIR__.'/fungsi.php';
checkPost();
$name=trim($_POST['customer']??'');
$address=trim($_POST['address']??'');
$method=$_POST['method']??'';
if(!$name || !$address || strlen($name)>100 || strlen($address)>500 || !in_array($method,['Transfer bank','Dompet digital'],true)){
    redirect('keranjang.php','Cek kembali data penerima dan metode pembayaran.');
}
try {
    // Transaksi membuat penyimpanan pesanan dan pengurangan stok berhasil bersama.
    $conn->beginTransaction();
    $rows=cartRows();
    if(!$rows || hash('sha256',serialize($rows))!==($_POST['summary']??'')){
        throw new RuntimeException('Keranjang berubah. Periksa lagi sebelum membayar.');
    }
    $total=array_sum(array_column($rows,'subtotal'));
    $code=strtoupper(bin2hex(random_bytes(8)));
    if($total>9999999999.99) throw new RuntimeException('Total melebihi kapasitas kolom total_price.');
    queryDB('INSERT INTO orders(order_number,total_price,date_time,status) VALUES(?,?,NOW(),?)',
        [$code,$total,'Lunas (simulasi)']);
    $orderId=$conn->lastInsertId();
    queryDB('INSERT INTO checkout_demo(order_id,customer,address,method) VALUES(?,?,?,?)',
        [$orderId,$name,$address,$method]);
    foreach($rows as $p){
        $qty=$p['qty'];
        $result=queryDB('UPDATE products SET quantity=quantity-? WHERE id=? AND quantity>=? AND price=?',
            [$qty,$p['id'],$qty,$p['price']]);
        if(!$result->rowCount()) throw new RuntimeException('Harga berubah atau stok kurang. Cek jumlah produk.');
        queryDB('INSERT INTO order_items(order_id,product_id,price,quantity) VALUES(?,?,?,?)',
            [$orderId,$p['id'],$p['price'],$qty]);
    }
    $conn->commit();
    $_SESSION['cart']=[];
    $_SESSION['last']=$code;
    redirect('nota.php');
} catch(Throwable $e){
    if($conn->inTransaction()) $conn->rollBack();
    redirect('keranjang.php',get_class($e)==='RuntimeException'?$e->getMessage():'Checkout gagal. Periksa tabel checkout_demo.');
}
