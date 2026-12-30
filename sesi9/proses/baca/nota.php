<?php
require_once __DIR__.'/../fungsi.php';
$code=$_SESSION['last']??'';
$order=queryDB('SELECT * FROM orders o JOIN checkout_demo d ON o.id=d.order_id WHERE order_number=?',[$code])->fetch();
if(!$order) redirect('katalog.php');
$title='Nota simulasi';
$items = queryDB('SELECT p.name,i.quantity AS qty,i.price FROM order_items i JOIN products p ON i.product_id=p.id WHERE order_id=?',[$order['order_id']]);
