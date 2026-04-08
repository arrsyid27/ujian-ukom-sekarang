<?php
require_once __DIR__ . '/functions.php';
require_login();

$pdo = db_connect();
$message = '';
$action = $_GET['action'] ?? '';
$product = ['name' => '', 'sku' => '', 'price' => '', 'stock' => ''];

if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch() ?: $product;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $sku = sanitize($_POST['sku'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $productId = $_POST['id'] ?? '';

    if ($name === '' || $sku === '' || $price <= 0) {
        $message = 'Nama, SKU, dan harga wajib diisi.';
    } else {
        if ($productId) {
            $stmt = $pdo->prepare('UPDATE products SET name = ?, sku = ?, price = ?, stock = ? WHERE id = ?');
            $stmt->execute([$name, $sku, $price, $stock, $productId]);
            $message = 'Produk berhasil diperbarui.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO products (name, sku, price, stock, created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute([$name, $sku, $price, $stock]);
            $message = 'Produk berhasil ditambahkan.';
        }
        redirect('products.php');
    }
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    flash('success', 'Produk berhasil dihapus.');
    redirect('products.php');
}

$products = $pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
$user = current_user();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo page_title('Produk'); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1><?php echo APP_SHORT; ?></h1>
            <p><?php echo APP_NAME; ?></p>
        </div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php" class="active">Produk</a>
            <a href="sales.php">Penjualan</a>
            <a href="stock_adjust.php">Stock Adjustment</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h2>Kelola Produk</h2>
                <p>Tambah, edit, atau hapus katalog produk.</p>
            </div>
        </header>
        <?php if ($message): ?><div class="alert success"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($flash = flash('success')): ?><div class="alert success"><?php echo $flash; ?></div><?php endif; ?>
        <section class="panel half">
            <div class="panel-body">
                <h3><?php echo $action === 'edit' ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h3>
                <form method="post" action="products.php">
                    <input type="hidden" name="id" value="<?php echo sanitize($product['id'] ?? ''); ?>">
                    <label>Nama Produk</label>
                    <input type="text" name="name" value="<?php echo sanitize($product['name']); ?>" required>
                    <label>SKU</label>
                    <input type="text" name="sku" value="<?php echo sanitize($product['sku']); ?>" required>
                    <label>Harga</label>
                    <input type="number" name="price" step="0.01" value="<?php echo sanitize($product['price']); ?>" required>
                    <label>Stok</label>
                    <input type="number" name="stock" value="<?php echo sanitize($product['stock']); ?>" required>
                    <button type="submit" class="btn primary"><?php echo $action === 'edit' ? 'Perbarui Produk' : 'Tambah Produk'; ?></button>
                </form>
            </div>
        </section>
        <section class="panel">
            <h3>Daftar Produk</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama</th><th>SKU</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php if ($products): ?>
                        <?php foreach ($products as $item): ?>
                        <tr>
                            <td><?php echo sanitize($item['name']); ?></td>
                            <td><?php echo sanitize($item['sku']); ?></td>
                            <td><?php echo format_currency($item['price']); ?></td>
                            <td><?php echo (int)$item['stock']; ?></td>
                            <td>
                                <a class="btn small" href="products.php?action=edit&id=<?php echo $item['id']; ?>">Edit</a>
                                <a class="btn danger small" href="products.php?action=delete&id=<?php echo $item['id']; ?>" onclick="return confirm('Hapus produk ini?');">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">Belum ada produk.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
