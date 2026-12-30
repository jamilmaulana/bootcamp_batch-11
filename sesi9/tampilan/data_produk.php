<?php
require __DIR__.'/../proses/baca/data_produk.php';
require __DIR__.'/komponen/header.php';
?>
<a href="katalog.php">← Katalog</a>
<div class="d-flex flex-wrap align-items-center justify-content-between my-4 gap-3"><h2>Kelola produk</h2>
<a href="form_input_produk.php" class="btn">+ Tambah produk</a></div>
<div class="table-responsive"><table class="table align-middle text-nowrap">
<thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach($list as $p): ?>
<tr><td><img class="mini me-2" src="../assets/images/<?=photo($p['image'])?>" alt=""><?=h($p['name'])?></td>
<td><?=h($p['category'])?></td><td><?=rp($p['price'])?></td><td><?=$p['quantity']?></td>
<td><form method="post" action="../proses/produk.php" class="delete">
<?php token() ?><input type="hidden" name="id" value="<?=$p['id']?>">
<a class="link-primary" href="form_input_produk.php?id=<?=$p['id']?>">Edit</a>
<button name="action" value="delete" class="plain text-danger ms-2">Hapus</button></form></td></tr>
<?php endforeach ?>
</tbody></table></div>
<?php require __DIR__.'/komponen/footer.php'; ?>
