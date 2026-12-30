<?php
require __DIR__.'/../proses/baca/nota.php';
require __DIR__.'/komponen/header.php';
?>
<section class="panel narrow">
<h2>Pembayaran simulasi berhasil</h2>
<p>Latihan saja • Tidak ada transfer uang</p>
<p>#<?=h($code)?> · <?=h($order['method'])?></p>
<b><?=h($order['customer'])?></b><p><?=h($order['address'])?></p>
<?php foreach($items as $line): ?>
<p><?=h($line['name'])?> × <?=$line['qty']?> <strong class="float-end"><?=rp($line['qty']*$line['price'])?></strong></p>
<?php endforeach ?>
<hr><h3>Total <?=rp($order['total_price'])?></h3>
<div class="d-print-none mt-4"><button class="btn" onclick="window.print()">Cetak nota</button> <a href="katalog.php">Kembali ke toko</a></div></section>
<?php require __DIR__.'/komponen/footer.php'; ?>
