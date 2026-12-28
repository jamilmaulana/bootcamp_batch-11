<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Produk</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Terpisah -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-sm-12">

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tambah Produk Baru</h5>
                    </div>
                    <div class="card-body">

                        <!-- Form dikirim ke product_input_form_process.php -->
                        <form id="formProduk" method="POST" action="proses_data_form_produk.php"  enctype="multipart/form-data" novalidate>

                            <div class="mb-3">
                                <label for="name" class="form-label">Name (Nama Produk)</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Laptop Asus VivoBook">
                                <div class="invalid-feedback" id="errorName">Nama produk tidak boleh kosong.</div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description (Deskripsi)</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Contoh: Laptop untuk pekerjaan dan kuliah"></textarea>
                                <div class="invalid-feedback" id="errorDescription">Deskripsi produk tidak boleh kosong.</div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image (Upload Gambar Produk)</label>
                                <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                                <div class="form-text">Hanya mendukung format: jpg, jpeg, png, webp.</div>
                                <div class="invalid-feedback" id="errorImage">File gambar wajib diupload (jpg, jpeg, png, webp).</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price (Harga)</label>
                                    <input type="number" class="form-control" id="price" name="price" placeholder="Contoh: 8000000" min="1">
                                    <div class="invalid-feedback" id="errorPrice">Harga harus berupa angka lebih dari 0.</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity (Jumlah Stok)</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Contoh: 12" min="1">
                                    <div class="invalid-feedback" id="errorQuantity">Quantity harus berupa angka lebih dari 0.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category ID</label>
                                <select class="form-select" id="category_id" name="category_id">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="1">1 - Elektronik</option>
                                    <option value="2">2 - Fashion</option>
                                    <option value="4">4 - Minuman</option>
                                </select>
                                <div class="invalid-feedback" id="errorCategory">Kategori wajib dipilih.</div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-mobile-full">Simpan Produk</button>
                                <button type="reset" class="btn btn-secondary btn-mobile-full" id="btnBersihkan">Bersihkan Form</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS Terpisah -->
    <script src="script.js"></script>
</body>
</html> 