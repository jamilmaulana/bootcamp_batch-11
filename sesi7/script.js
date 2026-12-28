document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formProduk');
    const inputName = document.getElementById('name');
    const inputDescription = document.getElementById('description');
    const inputImage = document.getElementById('image');
    const inputPrice = document.getElementById('price');
    const inputQuantity = document.getElementById('quantity');
    const inputCategory = document.getElementById('category_id');
    const btnBersihkan = document.getElementById('btnBersihkan');

    function setValidasi(inputEl, isValid, errorElId, pesan) {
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

             if (inputImage.files.length === 0) {
                setValidasi(inputImage, false, 'errorImage', 'File gambar wajib diupload.');
                formValid = false;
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
    }

    if (btnBersihkan) {
        btnBersihkan.addEventListener('click', function() {
            const fields = [inputName, inputDescription, inputImage, inputPrice, inputQuantity, inputCategory];
            fields.forEach(function(el) {
                if (el) el.classList.remove('is-invalid', 'is-valid');
            });
        });
    }
});