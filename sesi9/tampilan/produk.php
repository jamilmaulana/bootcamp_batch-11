<?php
require __DIR__.'/../proses/baca/produk.php';
require __DIR__.'/komponen/header.php';
?>
<a href="katalog.php">← Katalog</a>
<div class="row align-items-center g-4 mt-1"><div class="col-md-6"><?php require __DIR__.'/komponen/galeri.php'; ?></div>
<div class="col-md-6"><h1><?=h($title)?></h1><h2><?=rp($p['price'])?></h2>
<p class="my-4"><?=nl2br(h($p['description']))?></p><p>Stok tersedia &nbsp; <?=$p['quantity']?></p>
<?php if($p['quantity']): ?>
<form method="post" action="../proses/keranjang.php" class="tambah d-flex gap-2"><?php token() ?>
<input type="hidden" name="id" value="<?=$p['id']?>">
<input aria-label="Jumlah" class="form-control w-25" name="qty" type="number" min="1" max="<?=$p['quantity']?>" value="1" required>
<button name="action" value="add" class="btn">Tambah ke keranjang</button></form>
<?php endif ?></div></div>
<?php require __DIR__.'/komponen/footer.php'; ?>
