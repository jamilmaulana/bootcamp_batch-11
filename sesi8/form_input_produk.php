<?php
require_once 'koneksi.php';

// Mengambil semua daftar kategori
$stmtCat = $conn->query("SELECT id, name FROM category ORDER BY id ASC");
$categories = $stmtCat->fetchAll();

// Cek apakah mode Edit (ada parameter ?id=...)
$isEdit = false;
$produk = [
    'id'          => '',
    'name'        => '',
    'description' => '',
    'image'       => '',
    'price'       => '',
    'quantity'    => '',
    'category_id' => ''
];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmtProd = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmtProd->execute([':id' => (int)$_GET['id']]);
    $data = $stmtProd->fetch();
    if ($data) {
        $isEdit = true;
        $produk = $data;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Edit Produk' : 'Tambah Produk Baru'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="katalog.php">BeyStore</a>
            <a href="data_produk.php" class="btn btn-outline-secondary btn-sm">Kembali ke Data Produk</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-primary text-white rounded-top-4">
                        <h5 class="mb-0"><?php echo $isEdit ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="formProduk" method="POST" action="proses_data_form_produk.php" enctype="multipart/form-data" novalidate>
                            <input type="hidden" name="action" value="<?php echo $isEdit ? 'update' : 'create'; ?>">
                            <?php if ($isEdit): ?>
                                <input type="hidden" name="id" id="produkId" value="<?php echo (int)$produk['id']; ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="name" class="form-label">Name (Nama Produk)</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Laptop Asus VivoBook" value="<?php echo htmlspecialchars($produk['name']); ?>">
                                <div class="invalid-feedback" id="errorName">Nama produk tidak boleh kosong.</div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description (Deskripsi)</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Contoh: Laptop untuk pekerjaan dan kuliah"><?php echo htmlspecialchars($produk['description']); ?></textarea>
                                <div class="invalid-feedback" id="errorDescription">Deskripsi produk tidak boleh kosong.</div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image (Upload Gambar Produk)</label>
                                <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                                <div class="form-text">
                                    Hanya mendukung format: jpg, jpeg, png, webp.
                                    <?php if ($isEdit && !empty($produk['image'])): ?>
                                        Biarkan kosong jika tidak ingin mengganti gambar.
                                    <?php endif; ?>
                                </div>
                                <div class="invalid-feedback" id="errorImage">File gambar wajib diupload (jpg, jpeg, png, webp).</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price (Harga)</label>
                                    <input type="number" class="form-control" id="price" name="price" placeholder="Contoh: 8000000" min="1" value="<?php echo htmlspecialchars($produk['price']); ?>">
                                    <div class="invalid-feedback" id="errorPrice">Harga harus berupa angka lebih dari 0.</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity (Jumlah Stok)</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Contoh: 12" min="1" value="<?php echo htmlspecialchars($produk['quantity']); ?>">
                                    <div class="invalid-feedback" id="errorQuantity">Quantity harus berupa angka lebih dari 0.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category ID</label>
                                <select class="form-select" id="category_id" name="category_id">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo (int)$cat['id']; ?>" <?php echo ((string)$produk['category_id'] === (string)$cat['id']) ? 'selected' : ''; ?>>
                                            <?php echo (int)$cat['id']; ?> - <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback" id="errorCategory">Kategori wajib dipilih.</div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-mobile-full">
                                    <?php echo $isEdit ? 'Simpan Perubahan' : 'Simpan Produk'; ?>
                                </button>
                                <button type="reset" class="btn btn-secondary btn-mobile-full" id="btnBersihkan">Bersihkan Form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>