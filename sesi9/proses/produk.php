<?php
require_once __DIR__.'/fungsi.php';
checkPost();
$id=(int)($_POST['id']??0);
$old=$id?product($id):[];
$list='data_produk.php';
$form='form_input_produk.php?id='.$id;
if($id && !$old) redirect($list,'Produk tidak ditemukan.');
// Hanya bersihkan foto unggahan sesi 9, bukan aset contoh atau file sesi 8.
function cleanPhoto($file){
    if(preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',$file) && is_file(FOLDER_FOTO.$file)){
        unlink(FOLDER_FOTO.$file);
    }
}
if($_POST['action']==='delete' && $id){
    try {
        queryDB('DELETE FROM products WHERE id=?',[$id]);
    } catch(PDOException $e){
        redirect($list,'Produk yang sudah dipesan tidak dapat dihapus. Ubah stok menjadi 0 untuk menghentikan penjualan.');
    }
    foreach(fotoTambahan($id) as $foto) unlink($foto);
    unset($_SESSION['cart'][$id]);
    cleanPhoto($old['image']??'');
    redirect($list,'Produk dihapus.');
}
$name=trim($_POST['name']??'');
$description=trim($_POST['description']??'');
$price=$_POST['price']??'';
$qty=filter_var($_POST['quantity']??'',FILTER_VALIDATE_INT);
$cat=(int)($_POST['category_id']??0);
if($name==='' || strlen($name)>150 || !$description || strlen($description)>65535 ||
   !preg_match('/^[0-9]{1,10}(\.[0-9]{1,2})?$/D',$price) || $price<1 ||
   $qty===false || $qty<0 || $qty>2147483647 || !queryDB('SELECT id FROM category WHERE id=?',[$cat])->fetch()){
    redirect($form,'Periksa kembali nama, deskripsi, harga, stok, dan kategori.');
}
// Validasi semua gambar sebelum menyimpan perubahan.
$lama=fotoTambahan($id);
$hapus=[];
foreach($lama as $path){
    if(in_array(basename($path),(array)($_POST['hapus']??[]),true)) $hapus[]=$path;
}
$baru=[];
foreach($_FILES['galeri']['error']??[] as $i=>$error){
    if($error===UPLOAD_ERR_NO_FILE) continue;
    if($error!==UPLOAD_ERR_OK || $_FILES['galeri']['size'][$i]>2097152)
        redirect($form,'Maksimal 2 MB per foto tambahan.');
    $tmp=$_FILES['galeri']['tmp_name'][$i];
    $info=@getimagesize($tmp);
    $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$info['mime']??'']??null;
    if(!$ext) redirect($form,'Foto tambahan harus JPG, PNG atau WebP.');
    $baru[$tmp]=bin2hex(random_bytes(10)).'.'.$ext;
}
if(count($lama)-count($hapus)+count($baru)>3) redirect($form,'Maksimal tiga foto tambahan.');
$image=$old['image']??'';
$file=$_FILES['image']??null;
if($file && $file['error']!==UPLOAD_ERR_NO_FILE){
    if($file['error']!==UPLOAD_ERR_OK || $file['size']>2097152) redirect($form,'Unggah foto maksimal 2 MB.');
    $info=@getimagesize($file['tmp_name']);
    $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $ext=$types[$info['mime']??'']??null;
    if(!$ext) redirect($form,'Gunakan foto JPG, PNG, atau WebP.');
    $image=bin2hex(random_bytes(16)).'.'.$ext;
    if(!move_uploaded_file($file['tmp_name'],FOLDER_FOTO.$image)) redirect($form,'Periksa izin tulis folder images.');
}
if(!$image) redirect($form,'Pilih gambar produk.');
$tersimpan=[];
try {
    $conn->beginTransaction();
    $data=[$name,$description,$image,$price,$qty,$cat];
    if($id){
        $data[]=$id;
        queryDB('UPDATE products SET name=?,description=?,image=?,price=?,quantity=?,category_id=? WHERE id=?',$data);
    }else{
        queryDB('INSERT INTO products(name,description,image,price,quantity,category_id) VALUES(?,?,?,?,?,?)',$data);
        $id=(int)$conn->lastInsertId();
    }
    foreach($baru as $tmp=>$nama){
        $path=FOLDER_FOTO.'galeri_'.$id.'_'.count($tersimpan).'_'.$nama;
        if(!move_uploaded_file($tmp,$path)) throw new RuntimeException();
        $tersimpan[]=$path;
    }
    $conn->commit();
} catch(Throwable $e){
    if($conn->inTransaction()) $conn->rollBack();
    foreach($tersimpan as $path) unlink($path);
    if($image!==($old['image']??'')) cleanPhoto($image);
    redirect($form,'Gagal menyimpan produk. Periksa database dan izin folder foto.');
}
foreach($hapus as $path) unlink($path);
if($image!==($old['image']??'')) cleanPhoto($old['image']??'');
redirect($list,'Produk berhasil disimpan.');
