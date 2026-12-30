<?php
require_once __DIR__.'/../fungsi.php';
$q=trim($_GET['q']??'');
$cat=(int)($_GET['category_id']??0);
$sql='SELECT p.*,c.name AS category_name FROM products p LEFT JOIN category c ON c.id=p.category_id WHERE p.name LIKE ?';
$params=["%$q%"];
if($cat){ $sql.=' AND category_id=?'; $params[]=$cat; }
$products=queryDB($sql.' ORDER BY p.id',$params)->fetchAll();
$kategori = categories();
