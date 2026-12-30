<div class="aksi">
    <form method="get" action="produk.php" class="flex-grow-1">
        <input type="hidden" name="id" value="<?=$p['id']?>">
        <button type="submit" class="btn w-100 detail">Detail lengkap</button>
    </form>
    <form action="../proses/keranjang.php" method="post" class="tambah">
        <?php token() ?>
        <input type="hidden" name="id" value="<?=$p['id']?>">
        <input type="hidden" name="action" value="add">
        <button type="submit" class="btn" aria-label="Tambah <?=h($p['name'])?> ke keranjang" title="Tambah ke keranjang" <?=$p['quantity']?'':'disabled'?>>
            <?php if($p['quantity']): require __DIR__.'/ikon.php'; else: ?>Habis<?php endif ?>
        </button>
    </form>
</div>
