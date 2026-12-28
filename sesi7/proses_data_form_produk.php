<?php
// 1. Deklarasi Variabel
$name = "";
$description = "";
$image = "";
$price = 0;
$quantity = 0;
$category_id = 0;

$errors = [];
$totalNilaiStok = 0;
$kategoriNama = "";

// Cek apakah file diakses melalui metode POST dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $description = isset($_POST['description']) ? trim($_POST['description']) : "";
    $priceInput = isset($_POST['price']) ? trim($_POST['price']) : "";
    $quantityInput = isset($_POST['quantity']) ? trim($_POST['quantity']) : "";
    $categoryInput = isset($_POST['category_id']) ? trim($_POST['category_id']) : "";

    // Ambil data file gambar dari $_FILES
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $namaFile = trim($_FILES['image']['name']);
        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ekstensi, $ekstensiDiizinkan)) {
            $image = $namaFile;
        } else {
            $errors[] = "Format gambar tidak valid. Hanya file jpg, jpeg, png, dan webp yang diperbolehkan.";
        }
    } elseif (isset($_FILES['image']) && ($_FILES['image']['error'] == UPLOAD_ERR_INI_SIZE || $_FILES['image']['error'] == UPLOAD_ERR_FORM_SIZE)) {
        $errors[] = "Ukuran file gambar terlalu besar (melebihi batas server).";
    } else {
        $errors[] = "File gambar (image) wajib diupload.";
    }

    // 3. Validasi Sederhana (memastikan data tidak kosong)
    if (empty($name)) {
        $errors[] = "Nama produk (name) tidak boleh kosong.";
    }
    if (empty($description)) {
        $errors[] = "Deskripsi (description) tidak boleh kosong.";
    }
    if (empty($priceInput) || !is_numeric($priceInput) || $priceInput <= 0) {
        $errors[] = "Harga (price) harus diisi angka lebih dari 0.";
    } else {
        $price = (float)$priceInput;
    }
    if (empty($quantityInput) || !is_numeric($quantityInput) || $quantityInput <= 0) {
        $errors[] = "Stok (quantity) harus diisi angka lebih dari 0.";
    } else {
        $quantity = (int)$quantityInput;
    }
    if (empty($categoryInput)) {
        $errors[] = "Kategori (category_id) wajib dipilih.";
    } else {
        $category_id = (int)$categoryInput;
    }

    // Jika validasi lolos (tidak ada error), lakukan proses PHP
    if (empty($errors)) {
        // Contoh penggunaan Operator Aritmatika (harga * jumlah stok)
        $totalNilaiStok = $price * $quantity;

        // Contoh penggunaan If-Else untuk menentukan nama kategori berdasarkan category_id
        if ($category_id == 1) {
            $kategoriNama = "Elektronik";
        } elseif ($category_id == 2) {
            $kategoriNama = "Fashion";
        } elseif ($category_id == 4) {
            $kategoriNama = "Minuman";
        } else {
            $kategoriNama = "Lainnya";
        }
    }
} else {
    // Jika dibuka langsung tanpa submit form
    $errors[] = "Akses tidak valid. Silakan isi data melalui halaman form terlebih dahulu.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Proses Produk</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Terpisah -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container mt-5">
        <?php if (!empty($errors)): ?>
            <h1 class="mb-3">Terjadi Kesalahan</h1>
            <ul class="text-danger">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <a href="form_input_produk.php" class="btn btn-primary mt-2">Kembali</a>
        <?php else: ?>
            <h1 class="mb-3">Hasil Proses Data Produk</h1>
            <p>Nama Produk: <?php echo htmlspecialchars($name); ?></p>
            <p>Deskripsi: <?php echo htmlspecialchars($description); ?></p>
            <p>Harga Satuan: Rp <?php echo number_format($price, 0, ',', '.'); ?></p>
            <p>Kategori: <?php echo htmlspecialchars($kategoriNama); ?> (ID: <?php echo $category_id; ?>)</p>
            <p>Stok (Quantity): <?php echo $quantity; ?></p>
            <p>Total Nilai Stok: Rp <?php echo number_format($totalNilaiStok, 0, ',', '.'); ?></p>
            <p>File Gambar: <?php echo htmlspecialchars($image); ?></p>
            <a href="form_input_produk.php" class="btn btn-primary mt-2">Kembali</a>
        <?php endif; ?>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>