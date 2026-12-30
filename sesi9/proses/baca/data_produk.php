<?php
require_once __DIR__.'/../fungsi.php';
$title='Kelola produk';
$list=queryDB('SELECT p.*, c.name AS category FROM products p LEFT JOIN category c ON c.id=p.category_id ORDER BY p.id DESC');
