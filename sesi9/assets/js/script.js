document.querySelectorAll('.delete').forEach(form => {
  form.addEventListener('submit', event => {
    if (!confirm('Hapus produk ini dari katalog?')) event.preventDefault();
  });
});
const input = document.querySelector('input[type=file]');
input?.addEventListener('change', () => {
  const preview = document.querySelector('#preview');
  if (input.files.length) {
    preview.src = URL.createObjectURL(input.files[0]);
    preview.hidden = false;
  }
});

// Pratinjau singkat. Tautan detail di bawahnya tetap membuka halaman penuh.
document.querySelectorAll('.ringkas').forEach(link => {
  const modal = link.closest('article').nextElementSibling;
  link.onclick = e => {
    e.preventDefault();
    modal.showModal();
  };
  modal.querySelector('.tutup').onclick = () => modal.close();
  modal.onclick = e => {
    if (e.target === modal) modal.close();
  };
});

document.querySelectorAll('.galeri').forEach(box => {
  const photos = JSON.parse(box.dataset.foto);
  if (photos.length < 2) return;
  let current = 0;
  function move(step) {
    current = (current + step + photos.length) % photos.length;
    box.querySelector('img').src = '../assets/images/' + photos[current];
    box.querySelector('span').textContent = (current + 1) + ' / ' + photos.length;
  }
  box.querySelector('.prev').onclick = () => move(-1);
  box.querySelector('.next').onclick = () => move(1);
  (box.closest('dialog') || document).addEventListener('keydown', e => {
    if (e.target.tagName === 'INPUT') return;
    if (e.key === 'ArrowRight') move(1);
    if (e.key === 'ArrowLeft') move(-1);
  });
  let start;
  box.addEventListener('touchstart', e => start = e.touches[0]);
  box.addEventListener('touchend', e => {
    const dx = e.changedTouches[0].clientX - start.clientX;
    const dy = e.changedTouches[0].clientY - start.clientY;
    if (Math.abs(dx) > Math.max(35, Math.abs(dy))) move(dx < 0 ? 1 : -1);
  });
});

const basket = document.querySelector('.basket');
const notice = document.querySelector('#pesan');
let timer;
function showMessage(message, modal) {
  (modal || document.body).append(notice);
  notice.textContent = message;
  notice.hidden = false;
  clearTimeout(timer);
  timer = setTimeout(() => notice.hidden = true, 2200);
}
function fly(image) {
  if (!image || !image.animate || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const from = image.getBoundingClientRect();
  const to = basket.getBoundingClientRect();
  const copy = image.cloneNode();
  copy.className = 'terbang';
  copy.alt = '';
  document.body.append(copy);
  const position = (rect, scale) => 'translate(' + (rect.left + rect.width/2 - 30) + 'px,' +
    (rect.top + rect.height/2 - 30) + 'px) scale(' + scale + ')';
  const animation = copy.animate([{transform:position(from,1.5)}, {transform:position(to,.25)}],
    {duration:550, easing:'ease-in-out'});
  animation.onfinish = () => {
    copy.remove();
    basket.animate([{transform:'scale(1.2)'},{transform:'scale(1)'}],250);
  };
}
// Kirim hanya form tambah tanpa memuat ulang katalog.
document.querySelectorAll('form.tambah').forEach(form => {
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const button = form.querySelector('button');
    if (button.disabled) return;
    const modal = form.closest('dialog');
    const image = form.closest('article, dialog, .row').querySelector('img');
    const data = new FormData(form);
    data.set('action','add');
    button.disabled = true;
    try {
      const response = await fetch(form.getAttribute('action'), {method:'POST', body:data, headers:{Accept:'application/json'}});
      const result = await response.json();
      basket.querySelector('span').textContent = result.jumlah;
      if (!result.ok) return showMessage(result.pesan, modal?.open ? modal : null);
      if (modal?.open) modal.close();
      showMessage('Produk masuk ke keranjang');
      fly(modal ? modal.previousElementSibling.querySelector('img') : image);
    } catch {
      showMessage('Cek keranjang atau muat ulang halaman.', modal?.open ? modal : null);
    } finally {
      button.disabled = false;
    }
  });
});
