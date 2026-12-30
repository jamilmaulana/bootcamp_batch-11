<?php
require __DIR__.'/../proses/baca/katalog.php';
require __DIR__.'/komponen/header.php';
?>
<?php if(!$cat && !$q): ?>
<section class="hero">
<small>BEYSTORE  •  KOLEKSI PILIHAN</small>
<h1>Gaya baru,<br>suasana baru.</h1>
<a class="btn" href="#koleksi">Jelajahi koleksi &nbsp; →</a>
</section>
<?php endif ?>
<div id="koleksi" class="d-flex justify-content-between align-items-center mt-4 mb-3">
<h2><?=$q!==''?'Hasil untuk “'.h($q).'”':'Koleksi produk'?></h2><span><?=count($products)?> produk</span></div>
<div class="filters d-flex gap-2 mb-4">
<?php foreach(array_merge([['id'=>0,'name'=>'Semua']],$kategori) as $c): ?>
<a class="<?=$cat==(int)$c['id']?'active':''?>" href="katalog.php?category_id=<?=$c['id']?>&amp;q=<?=urlencode($q)?>#koleksi"><?=h($c['name'])?></a>
<?php endforeach ?>
</div>
<?php if(!$products): ?>Produk tidak ditemukan. <a class="link-primary" href="katalog.php">Reset pencarian</a><?php endif ?>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
<?php foreach($products as $p): ?>
<div class="col">
    <article>
        <button type="button" class="ringkas" aria-haspopup="dialog" aria-label="Pratinjau <?=h($p['name'])?>">
            <img src="../assets/images/<?=photo($p['image'])?>" alt="">
            <small><?=h($p['category_name'])?></small>
            <span class="judul-barang"><?=h($p['name'])?></span>
            <strong><?=rp($p['price'])?></strong>
        </button>
        <?php require __DIR__.'/komponen/aksi.php'; ?>
    </article>
    <dialog aria-label="<?=h($p['name'])?>">
        <button type="button" class="tutup" aria-label="Tutup">×</button>
        <?php require __DIR__.'/komponen/galeri.php'; ?>
        <section>
            <small><?=h($p['category_name'])?> · Stok <?=$p['quantity']?></small>
            <h2><?=h($p['name'])?></h2>
            <strong><?=rp($p['price'])?></strong>
            <p><?=h($p['description'])?></p>
            <?php require __DIR__.'/komponen/aksi.php'; ?>
        </section>
    </dialog>
</div>
<?php endforeach ?>
</div>
<?php require __DIR__.'/komponen/footer.php'; ?>
