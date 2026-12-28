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
     if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $namaFile = trim($_FILES['image']['name']);
        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ekstensi, $ekstensiDiizinkan)) {
            $image = $namaFile;
        } else {
            $errors[] = "Format gambar tidak valid. Hanya file jpg, jpeg, png, dan webp yang diperbolehkan.";
        }
    }

    // 3. Validasi Sederhana (memastikan data tidak kosong)
    if (empty($name)) {
        $errors[] = "Nama produk (name) tidak boleh kosong.";
    }
    if (empty($description)) {
        $errors[] = "Deskripsi (description) tidak boleh kosong.";
    }
    if (empty($image) && (!isset($_FILES['image']) || $_FILES['image']['error'] != UPLOAD_ERR_OK)) {
        $errors[] = "File gambar (image) wajib diupload.";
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
        <div class="row justify-content-center">
            <div class="col-md-7 col-sm-12">

                <?php if (!empty($errors)): ?>
                    <!-- Tampilan Jika Validasi Gagal -->
                    <div class="card shadow-sm border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">Validasi Gagal</h5>
                        </div>
                        <div class="card-body">
                            <p>Data tidak dapat diproses karena alasan berikut:</p>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="product_input_form.php" class="btn btn-secondary btn-mobile-full">Kembali ke Form</a>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Tampilan Jika Validasi Berhasil -->
                    <div class="card shadow-sm border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Data Berhasil Diproses</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered mb-3">
                                <tbody>
                                    <tr>
                                        <th width="35%">Name</th>
                                        <td><?php echo htmlspecialchars($name); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Description</th>
                                        <td><?php echo htmlspecialchars($description); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Image</th>
                                        <td><?php echo htmlspecialchars($image); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Price</th>
                                        <td>Rp <?php echo number_format($price, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Quantity</th>
                                        <td><?php echo $quantity; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Category ID (If-Else)</th>
                                        <td><?php echo $category_id . " (" . $kategoriNama . ")"; ?></td>
                                    </tr>
                                    <tr class="table-light">
                                        <th>Total Nilai Stok (Operator)</th>
                                        <td><strong>Rp <?php echo number_format($totalNilaiStok, 2, ',', '.'); ?></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <a href="product_input_form.php" class="btn btn-primary btn-mobile-full">Input Produk Lain</a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>