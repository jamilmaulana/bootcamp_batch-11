document.addEventListener('DOMContentLoaded', function() {
    // --- BAGIAN 1: VALIDASI FORM INPUT / EDIT PRODUK ---
    const form = document.getElementById('formProduk');
    const produkId = document.getElementById('produkId'); // hanya ada saat mode Edit
    const inputName = document.getElementById('name');
    const inputDescription = document.getElementById('description');
    const inputImage = document.getElementById('image');
    const inputPrice = document.getElementById('price');
    const inputQuantity = document.getElementById('quantity');
    const inputCategory = document.getElementById('category_id');
    const btnBersihkan = document.getElementById('btnBersihkan');

    function setValidasi(inputEl, isValid, errorElId, pesan) {
        if (!inputEl) return;
        const errorEl = document.getElementById(errorElId);
        if (isValid) {
            inputEl.classList.remove('is-invalid');
            inputEl.classList.add('is-valid');
        } else {
            inputEl.classList.remove('is-valid');
            inputEl.classList.add('is-invalid');
            if (pesan && errorEl) {
                errorEl.textContent = pesan;
            }
        }
    }

    if (form) {
        form.addEventListener('submit', function(event) {
            let formValid = true;
            const isEdit = Boolean(produkId);

            if (inputName.value.trim() === '') {
                setValidasi(inputName, false, 'errorName', 'Nama produk tidak boleh kosong.');
                formValid = false;
            } else {
                setValidasi(inputName, true, 'errorName');
            }

            if (inputDescription.value.trim() === '') {
                setValidasi(inputDescription, false, 'errorDescription', 'Deskripsi produk tidak boleh kosong.');
                formValid = false;
            } else {
                setValidasi(inputDescription, true, 'errorDescription');
            }

            // Gambar wajib hanya saat tambah baru; saat edit opsional
            if (inputImage.files.length === 0) {
                if (!isEdit) {
                    setValidasi(inputImage, false, 'errorImage', 'File gambar wajib diupload.');
                    formValid = false;
                } else {
                    inputImage.classList.remove('is-invalid');
                }
            } else {
                const fileName = inputImage.files[0].name;
                const fileExt = fileName.split('.').pop().toLowerCase();
                const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];

                if (!allowedExts.includes(fileExt)) {
                    setValidasi(inputImage, false, 'errorImage', 'Format tidak valid. Hanya boleh jpg, jpeg, png, dan webp.');
                    formValid = false;
                } else {
                    setValidasi(inputImage, true, 'errorImage');
                }
            }

            const priceVal = parseFloat(inputPrice.value);
            if (inputPrice.value.trim() === '' || isNaN(priceVal) || priceVal <= 0) {
                setValidasi(inputPrice, false, 'errorPrice', 'Harga harus berupa angka lebih dari 0.');
                formValid = false;
            } else {
                setValidasi(inputPrice, true, 'errorPrice');
            }

            const qtyVal = parseInt(inputQuantity.value, 10);
            if (inputQuantity.value.trim() === '' || isNaN(qtyVal) || qtyVal <= 0) {
                setValidasi(inputQuantity, false, 'errorQuantity', 'Quantity harus berupa angka lebih dari 0.');
                formValid = false;
            } else {
                setValidasi(inputQuantity, true, 'errorQuantity');
            }

            if (inputCategory.value === '') {
                setValidasi(inputCategory, false, 'errorCategory', 'Kategori wajib dipilih.');
                formValid = false;
            } else {
                setValidasi(inputCategory, true, 'errorCategory');
            }

            if (!formValid) {
                event.preventDefault();
                event.stopPropagation();
            }
        });

        [inputName, inputDescription, inputPrice, inputQuantity].forEach(function(el) {
            if (el) {
                el.addEventListener('input', function() {
                    if (el.value.trim() !== '') el.classList.remove('is-invalid');
                });
            }
        });

        if (inputImage) {
            inputImage.addEventListener('change', function() {
                if (inputImage.files.length > 0) inputImage.classList.remove('is-invalid');
            });
        }

        if (inputCategory) {
            inputCategory.addEventListener('change', function() {
                if (inputCategory.value !== '') inputCategory.classList.remove('is-invalid');
            });
        }
    }

    if (btnBersihkan) {
        btnBersihkan.addEventListener('click', function() {
            const fields = [inputName, inputDescription, inputImage, inputPrice, inputQuantity, inputCategory];
            fields.forEach(function(el) {
                if (el) el.classList.remove('is-invalid', 'is-valid');
            });
        });
    }

    // --- BAGIAN 2: MODAL DETAIL PRODUK & KERANJANG (NusaStore) ---
    const cartBadge = document.getElementById('cartBadge');
    let cartItems = JSON.parse(localStorage.getItem('nusastore_cart') || '[]');

    function updateCartBadge() {
        if (cartBadge) {
            cartBadge.textContent = cartItems.length;
        }
    }

    function addToCart(productId) {
        cartItems.push(productId);
        localStorage.setItem('nusastore_cart', JSON.stringify(cartItems));
        updateCartBadge();
    }

    updateCartBadge();

    document.querySelectorAll('.btn-add-cart').forEach(function(btn) {
        btn.addEventListener('click', function() {
            addToCart(btn.dataset.id);
        });
    });

    const modalEl = document.getElementById('productDetailModal');
    const modalAddBtn = document.getElementById('modalAddToCart');
    if (modalEl && typeof bootstrap !== 'undefined') {
        const detailModal = new bootstrap.Modal(modalEl);

        document.querySelectorAll('.btn-detail').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('modalCategory').textContent = btn.dataset.category;
                document.getElementById('modalName').textContent = btn.dataset.name;
                document.getElementById('modalPrice').textContent = 'Rp ' + Number(btn.dataset.price).toLocaleString('id-ID');
                document.getElementById('modalDescription').textContent = btn.dataset.description;
                document.getElementById('modalStock').textContent = btn.dataset.stock;
                document.getElementById('modalImage').src = btn.dataset.image;
                modalAddBtn.dataset.id = btn.dataset.id;
                detailModal.show();
            });
        });

        if (modalAddBtn) {
            modalAddBtn.addEventListener('click', function() {
                addToCart(modalAddBtn.dataset.id);
                detailModal.hide();
            });
        }
    }
});