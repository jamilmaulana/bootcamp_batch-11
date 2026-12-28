<?php
require_once 'koneksi.php';

// Mengambil daftar kategori
$stmtCat = $conn->query("SELECT id, name FROM category ORDER BY id ASC");
$categories = $stmtCat->fetchAll();

// Menangkap filter pencarian & kategori
$searchKeyword  = isset($_GET['search']) ? trim($_GET['search']) : "";
$filterCategory = isset($_GET['category_id']) ? trim($_GET['category_id']) : "";
$status         = isset($_GET['status']) ? trim($_GET['status']) : "";

$sql = "SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN category c ON p.category_id = c.id
        WHERE 1=1";
$params = [];

if ($searchKeyword !== "") {
    $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
    $params[':search'] = "%" . $searchKeyword . "%";
}

if ($filterCategory !== "" && is_numeric($filterCategory)) {
    $sql .= " AND p.category_id = :category_id";
    $params[':category_id'] = (int)$filterCategory;
}

$sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="katalog.php">BeyStore</a>
            <a href="katalog.php" class="btn btn-outline-secondary btn-sm">Lihat Katalog</a>
        </div>
    </nav>

    <div class="container py-4">
        <h1 class="mb-3 fw-bold">Data Produk</h1>

        <?php if ($status === 'added'): ?>
            <div class="alert alert-success">Produk berhasil ditambahkan.</div>
        <?php elseif ($status === 'updated'): ?>
            <div class="alert alert-success">Produk berhasil diperbarui.</div>
        <?php elseif ($status === 'deleted'): ?>
            <div class="alert alert-success">Produk berhasil dihapus.</div>
        <?php endif; ?>

        <div class="mb-3">
            <a href="form_input_produk.php" class="btn btn-primary">Tambah Produk</a>
        </div>

        <!-- Form Pencarian & Filter -->
        <form method="GET" action="data_produk.php" class="row g-2 align-items-end mb-4">
            <div class="col-12 col-md-5">
                <label for="search" class="form-label">Cari produk</label>
                <input type="text" class="form-control" id="search" name="search" placeholder="Nama atau deskripsi produk" value="<?php echo htmlspecialchars($searchKeyword); ?>">
            </div>
            <div class="col-12 col-md-4">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat['id']; ?>" <?php echo ($filterCategory === (string)$cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="data_produk.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <!-- Tabel Data Produk -->
        <div class="table-responsive bg-white rounded-3 shadow-sm">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $p): ?>
                            <?php
                            $gambar = htmlspecialchars($p['image']);
                            $srcGambar = (!empty($gambar) && (str_starts_with($gambar, 'http') || file_exists('images/' . $gambar)))
                                ? (str_starts_with($gambar, 'http') ? $gambar : 'images/' . $gambar)
                                : 'https://placehold.co/100x100/eef2ff/64748b?text=No+Image';
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['name']); ?></td>
                                <td><?php echo htmlspecialchars($p['description']); ?></td>
                                <td class="text-center">
                                    <img src="<?php echo $srcGambar; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>"
                                         style="width: 72px; height: 72px; object-fit: cover; border-radius: 0.5rem;">
                                </td>
                                <td><?php echo number_format($p['price'], 2, '.', ''); ?></td>
                                <td><?php echo (int)$p['quantity']; ?></td>
                                <td><?php echo htmlspecialchars($p['category_name'] ?? 'Lainnya'); ?></td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <a href="form_input_produk.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form method="POST" action="proses_data_form_produk.php" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data produk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>