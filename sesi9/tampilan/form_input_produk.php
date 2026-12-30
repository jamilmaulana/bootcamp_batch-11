<?php
require __DIR__.'/../proses/baca/form_input_produk.php';
require __DIR__.'/komponen/header.php';
?>
<form class="panel narrow" method="post" enctype="multipart/form-data" action="../proses/produk.php">
<h2 class="mb-4"><?=$title?></h2>
<?php token() ?><input type="hidden" name="id" value="<?=$id?>">
<label>Nama produk<input class="form-control" name="name" maxlength="150" value="<?=h($p['name']??'')?>" required></label>
<label>Deskripsi<textarea class="form-control" name="description" rows="3" required><?=h($p['description']??'')?></textarea></label>
<div class="row"><div class="col-sm-7"><label>Harga (Rp)<input class="form-control" type="number" min="1" step="0.01" max="9999999999.99" name="price" value="<?=h($p['price']??'')?>" required></label></div>
<div class="col-sm-5"><label>Stok<input class="form-control" type="number" min="0" max="2147483647" name="quantity" value="<?=h($p['quantity']??0)?>" required></label></div></div>
<label>Kategori<select class="form-select" name="category_id" required><option value="">Pilih kategori</option>
<?php foreach($kategori as $c): ?><option value="<?=$c['id']?>" <?=($p['category_id']??0)==$c['id']?'selected':''?>><?=h($c['name'])?></option><?php endforeach ?>
</select></label>
<label>Foto produk (JPG, PNG, WebP hingga 2 MB)
<input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp" <?=$id?'':'required'?>></label>
<img id="preview" class="mini mb-3" alt="Pratinjau" <?=$id?'src="../assets/images/'.photo($p['image']).'"':'hidden'?>>
<fieldset class="mb-3">
  <legend class="fs-6 fw-bold">Foto tambahan (opsional)</legend>
  <p>Pilih hingga 3 foto tambahan. Maksimal 2 MB per foto.</p>
  <?php foreach(fotoTambahan($id) as $foto): ?>
  <label class="d-inline-block">
    <img class="mini" src="../assets/images/<?=h(basename($foto))?>" alt="Foto tambahan">
    <input type="checkbox" name="hapus[]" value="<?=h(basename($foto))?>"> Hapus
  </label>
  <?php endforeach ?>
  <input type="file" name="galeri[]" multiple class="form-control" accept="image/jpeg,image/png,image/webp">
</fieldset>
<div><button class="btn me-3" name="action" value="save">Simpan produk</button><a href="data_produk.php">Batal</a></div>
</form>
<?php require __DIR__.'/komponen/footer.php'; ?>
