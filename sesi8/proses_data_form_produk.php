<?php
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_produk.php");
    exit;
}

$action = isset($_POST['action']) ? $_POST['action'] : 'create';
$folderTujuan = __DIR__ . '/images/';
if (!is_dir($folderTujuan)) {
    mkdir($folderTujuan, 0777, true);
}

// --- PROSES DELETE ---
if ($action === 'delete') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id > 0) {
        // Hapus file gambar lama jika ada
        $stmtGet = $conn->prepare("SELECT image FROM products WHERE id = :id");
        $stmtGet->execute([':id' => $id]);
        $row = $stmtGet->fetch();
        if ($row && !empty($row['image']) && file_exists($folderTujuan . $row['image'])) {
            unlink($folderTujuan . $row['image']);
        }

        $stmtDel = $conn->prepare("DELETE FROM products WHERE id = :id");
        $stmtDel->execute([':id' => $id]);
    }
    header("Location: data_produk.php?status=deleted");
    exit;
}

// --- PROSES CREATE & UPDATE ---
$id            = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name          = isset($_POST['name']) ? trim($_POST['name']) : "";
$description   = isset($_POST['description']) ? trim($_POST['description']) : "";
$priceInput    = isset($_POST['price']) ? trim($_POST['price']) : "";
$quantityInput = isset($_POST['quantity']) ? trim($_POST['quantity']) : "";
$categoryInput = isset($_POST['category_id']) ? trim($_POST['category_id']) : "";

$errors = [];

if (empty($name)) {
    $errors[] = "Nama produk tidak boleh kosong.";
}
if (empty($description)) {
    $errors[] = "Deskripsi tidak boleh kosong.";
}
if (empty($priceInput) || !is_numeric($priceInput) || $priceInput <= 0) {
    $errors[] = "Harga harus berupa angka lebih dari 0.";
}
if (empty($quantityInput) || !is_numeric($quantityInput) || $quantityInput <= 0) {
    $errors[] = "Stok harus berupa angka lebih dari 0.";
}
if (empty($categoryInput) || !is_numeric($categoryInput)) {
    $errors[] = "Kategori wajib dipilih.";
}

$imageName = null;
$adaFileBaru = isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK;

if ($adaFileBaru) {
    $namaFileAsli = trim($_FILES['image']['name']);
    $ekstensi = strtolower(pathinfo($namaFileAsli, PATHINFO_EXTENSION));
    $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $ekstensiDiizinkan)) {
        $errors[] = "Format gambar tidak valid. Hanya jpg, jpeg, png, dan webp yang diperbolehkan.";
    } else {
        $imageName = time() . '_' . basename($namaFileAsli);
    }
} elseif ($action === 'create') {
    $errors[] = "File gambar wajib diupload.";
}

if (!empty($errors)) {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Error</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>';
    echo '<body class="container py-5"><h1>Terjadi Kesalahan</h1><ul class="text-danger">';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err) . '</li>';
    }
    echo '</ul><a href="javascript:history.back()" class="btn btn-primary mt-2">Kembali</a></body></html>';
    exit;
}

if ($adaFileBaru) {
    move_uploaded_file($_FILES['image']['tmp_name'], $folderTujuan . $imageName);
}

try {
    if ($action === 'update' && $id > 0) {
        if ($imageName !== null) {
            // Hapus gambar lama jika diganti
            $stmtOld = $conn->prepare("SELECT image FROM products WHERE id = :id");
            $stmtOld->execute([':id' => $id]);
            $old = $stmtOld->fetch();
            if ($old && !empty($old['image']) && file_exists($folderTujuan . $old['image'])) {
                unlink($folderTujuan . $old['image']);
            }

            $sql = "UPDATE products
                    SET name = :name, description = :description, image = :image, price = :price, quantity = :quantity, category_id = :category_id
                    WHERE id = :id";
            $params = [
                ':name'        => $name,
                ':description' => $description,
                ':image'       => $imageName,
                ':price'       => (float)$priceInput,
                ':quantity'    => (int)$quantityInput,
                ':category_id' => (int)$categoryInput,
                ':id'          => $id
            ];
        } else {
            $sql = "UPDATE products
                    SET name = :name, description = :description, price = :price, quantity = :quantity, category_id = :category_id
                    WHERE id = :id";
            $params = [
                ':name'        => $name,
                ':description' => $description,
                ':price'       => (float)$priceInput,
                ':quantity'    => (int)$quantityInput,
                ':category_id' => (int)$categoryInput,
                ':id'          => $id
            ];
        }
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        header("Location: data_produk.php?status=updated");
        exit;
    } else {
        $sql = "INSERT INTO products (name, description, image, price, quantity, category_id)
                VALUES (:name, :description, :image, :price, :quantity, :category_id)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name'        => $name,
            ':description' => $description,
            ':image'       => $imageName,
            ':price'       => (float)$priceInput,
            ':quantity'    => (int)$quantityInput,
            ':category_id' => (int)$categoryInput
        ]);
        header("Location: data_produk.php?status=added");
        exit;
    }
} catch (PDOException $e) {
    die("Gagal memproses data: " . $e->getMessage());
}
?>