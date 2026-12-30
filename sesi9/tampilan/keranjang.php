<?php
require __DIR__.'/../proses/baca/keranjang.php';
require __DIR__.'/komponen/header.php';
?>
<a href="katalog.php">← Lanjut belanja</a><h1 class="my-4">Keranjang belanja</h1>
<?php if(!$rows): ?><p>Keranjang masih kosong.</p><?php else: ?>
<div class="row g-4"><div class="col-lg-7">
<?php foreach($rows as $p): ?>
<form method="post" action="../proses/keranjang.php" class="d-flex flex-wrap align-items-center gap-3 border-bottom py-3"><?php token() ?>
<input type="hidden" name="id" value="<?=$p['id']?>">
<img class="mini" src="../assets/images/<?=photo($p['image'])?>" alt="">
<div class="me-auto"><b><?=h($p['name'])?></b><br><?=rp($p['price'])?> × <?=$p['qty']?> = <?=rp($p['subtotal'])?><br>Stok <?=$p['quantity']?></div>
<input class="form-control" style="width:82px" aria-label="Jumlah" type="number" name="qty" min="1" max="<?=$p['quantity']?>" value="<?=$p['qty']?>" required>
<button class="btn" name="action" value="set">Ubah</button><button class="plain text-danger" name="action" value="remove" formnovalidate>Hapus</button>
</form>
<?php endforeach ?>
<p class="mt-3">Klik Ubah untuk menyimpan jumlah sebelum membayar.</p></div>
<div class="col-lg-5"><form method="post" action="../proses/bayar.php" class="panel">
<?php token() ?><input type="hidden" name="summary" value="<?=hash('sha256',serialize($rows))?>">
<h2>Checkout</h2><p>Gunakan data contoh. Tidak ada uang yang ditarik.</p>
<label>Nama penerima<input class="form-control" name="customer" maxlength="100" required></label>
<label>Alamat pengiriman<textarea class="form-control" name="address" maxlength="500" required></textarea></label>
<label>Metode simulasi<select class="form-select" name="method"><option>Transfer bank</option><option>Dompet digital</option></select></label>
<p>Gratis ongkir</p><h3>Total <?=rp($total)?></h3><button class="btn w-100 mt-3">Bayar sekarang (simulasi)</button></form></div></div>
<?php endif; require __DIR__.'/komponen/footer.php'; ?>
