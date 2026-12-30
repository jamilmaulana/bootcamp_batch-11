<?php $foto=array_merge([photo($p['image'])],array_map('basename',fotoTambahan($p['id']))); ?>
<div class="galeri" data-foto="<?=h(json_encode($foto))?>">
    <img class="img-fluid w-100" src="../assets/images/<?=h($foto[0])?>" alt="<?=h($p['name'])?>">
    <?php if(count($foto)>1): ?>
    <button type="button" class="prev" aria-label="Foto sebelumnya">‹</button>
    <button type="button" class="next" aria-label="Foto berikutnya">›</button>
    <span aria-live="polite">1 / <?=count($foto)?></span>
    <?php endif ?>
</div>
