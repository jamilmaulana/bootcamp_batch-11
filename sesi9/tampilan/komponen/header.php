<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>BeyStore • <?=h($title??'Belanja')?></title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css?v=<?=filemtime(__DIR__.'/../../assets/css/style.css')?>"><script src="../assets/js/script.js?v=<?=filemtime(__DIR__.'/../../assets/js/script.js')?>" defer></script></head>
<body><header><nav class="container d-flex align-items-center gap-3 flex-wrap">
<a class="brand me-auto" href="katalog.php"><b>B</b>BeyStore</a>
<form class="search d-flex" action="katalog.php"><input type="search" placeholder="Cari produk di BeyStore" name="q" aria-label="Cari produk" value="<?=h($q??'')?>"><button aria-label="Cari"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg></button></form>
<a href="data_produk.php">Kelola produk</a>
<a class="basket" href="keranjang.php" aria-label="Keranjang"><?php require __DIR__.'/ikon.php'; ?><span> <?=array_sum($_SESSION['cart'])?></span></a>
</nav></header><div id="pesan" role="status" hidden></div><main class="container py-4">
<?php if(!empty($_SESSION['info'])): ?><div class="alert alert-info" role="status"><?=h($_SESSION['info'])?></div><?php endif; unset($_SESSION['info']); ?>
