<?php
require_once 'koneksi.php';

// Mengambil semua daftar kategori dari tabel category
$stmtCat = $conn->query("SELECT id, name FROM category ORDER BY id ASC");
$categories = $stmtCat->fetchAll();

// Menangkap filter kategori dari URL
$filterCategory = isset($_GET['category_id']) ? trim($_GET['category_id']) : "";

$sql = "SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN category c ON p.category_id = c.id
        WHERE 1=1";
$params = [];

if ($filterCategory !== "" && is_numeric($filterCategory)) {
    $sql .= " AND p.category_id = :category_id";
    $params[':category_id'] = (int)$filterCategory;
}

$sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BeyStore - Katalog Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="katalog.php">BeyStore</a>
      <div class="d-flex align-items-center gap-2">
        <a href="data_produk.php" class="btn btn-outline-secondary btn-sm">Kelola Produk</a>
        <a href="form_input_produk.php" class="btn btn-outline-primary btn-sm">Tambah Produk</a>
        <button type="button" class="btn btn-outline-primary btn-sm position-relative" id="btnKeranjang">
          Keranjang
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge">0</span>
        </button>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <!-- Filter Kategori Pill -->
    <section class="card border-0 shadow-sm p-3 mb-4">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="katalog.php" class="btn btn-sm rounded-pill px-3 <?php echo ($filterCategory === '') ? 'btn-primary' : 'btn-outline-secondary'; ?>">
          Semua Produk
        </a>
        <?php foreach ($categories as $cat): ?>
          <a href="katalog.php?category_id=<?php echo (int)$cat['id']; ?>"
             class="btn btn-sm rounded-pill px-3 <?php echo ($filterCategory === (string)$cat['id']) ? 'btn-primary' : 'btn-outline-secondary'; ?>">
            <?php echo htmlspecialchars($cat['name']); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <p class="text-secondary mb-3">Menampilkan <?php echo count($products); ?> produk</p>

    <!-- Daftar Produk menggunakan Looping PHP -->
    <div class="row g-3">
      <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
          <?php
          $namaKategori = !empty($product['category_name']) ? $product['category_name'] : 'Lainnya';
          $gambar = htmlspecialchars($product['image']);
          $srcGambar = (!empty($gambar) && (str_starts_with($gambar, 'http') || file_exists('images/' . $gambar)))
              ? (str_starts_with($gambar, 'http') ? $gambar : 'images/' . $gambar)
              : 'https://placehold.co/600x400/eef2ff/64748b?text=Gambar+tidak+tersedia';
          ?>
          <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="card product-card shadow-sm h-100">
              <img src="<?php echo $srcGambar; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>"
                   onerror="this.src='https://placehold.co/600x400/eef2ff/64748b?text=Gambar+tidak+tersedia'">
              <div class="card-body d-flex flex-column">
                <span class="badge bg-primary-subtle text-primary mb-2 align-self-start"><?php echo htmlspecialchars($namaKategori); ?></span>
                <h2 class="h6 fw-bold mb-1"><?php echo htmlspecialchars($product['name']); ?></h2>
                <p class="text-secondary small description flex-grow-1 mb-2"><?php echo htmlspecialchars($product['description']); ?></p>
                <p class="price-blue mb-3">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                <div class="d-flex gap-2 mt-auto">
                  <button type="button"
                          class="btn btn-outline-secondary btn-sm flex-fill btn-detail"
                          data-id="<?php echo (int)$product['id']; ?>"
                          data-name="<?php echo htmlspecialchars($product['name']); ?>"
                          data-category="<?php echo htmlspecialchars($namaKategori); ?>"
                          data-price="<?php echo (float)$product['price']; ?>"
                          data-description="<?php echo htmlspecialchars($product['description']); ?>"
                          data-image="<?php echo $srcGambar; ?>"
                          data-stock="<?php echo (int)$product['quantity']; ?>">
                    Detail
                  </button>
                  <button type="button"
                          class="btn btn-primary btn-sm flex-fill btn-add-cart"
                          data-id="<?php echo (int)$product['id']; ?>">
                    Beli
                  </button>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="alert alert-warning">Produk tidak ditemukan.</p>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <!-- Modal Detail Produk -->
  <div class="modal fade" id="productDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 shadow">
        <div class="modal-header border-0 pb-0">
          <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill" id="modalCategory">Kategori</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-4 align-items-center">
            <div class="col-md-6">
              <div class="rounded-4 overflow-hidden bg-light text-center">
                <img id="modalImage" src="" alt="Preview Produk" class="img-fluid w-100 modal-product-image"
                     onerror="this.src='https://placehold.co/600x400/eef2ff/64748b?text=Gambar+tidak+tersedia'">
              </div>
            </div>
            <div class="col-md-6">
              <h3 class="fw-bold mb-2" id="modalName">Nama Produk</h3>
              <p class="fs-4 fw-bold text-primary mb-2" id="modalPrice">Rp 0</p>
              <p class="text-secondary mb-3" id="modalDescription">Deskripsi produk.</p>
              <p class="small text-muted mb-4">Stok tersedia: <span id="modalStock">0</span></p>
              <button type="button" class="btn btn-primary btn-lg w-100 rounded-pill btn-add-cart-modal" id="modalAddToCart">
                Tambah ke Keranjang
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>