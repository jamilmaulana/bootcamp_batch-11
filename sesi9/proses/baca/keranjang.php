<?php
require_once __DIR__.'/../fungsi.php';
$rows=cartRows();
$total=array_sum(array_column($rows,'subtotal'));
$title='Keranjang';
