<?php
require_once __DIR__ . '/functions.php';
require_login();

$pdo = db_connect();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $changeQty = (int)($_POST['change_qty'] ?? 0);
    $reason = sanitize($_POST['reason'] ?? '');

    if ($productId <= 0 || $changeQty === 0 || $reason === '') {
        $message = 'Pilih produk, jumlah penyesuaian, dan alasan.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO stock_adjustments (product_id, change_qty, reason, adjusted_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$productId, $changeQty, $reason]);
        $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?')->execute([$changeQty, $productId]);
        flash('success', 'Penyesuaian stok berhasil disimpan.');
        redirect('stock_adjust.php');
    }
}

$products = $pdo->query('SELECT id, name, stock FROM products ORDER BY name ASC')->fetchAll();
$adjustments = $pdo->query('SELECT a.*, p.name AS product_name FROM stock_adjustments a JOIN products p ON a.product_id = p.id ORDER BY a.adjusted_at DESC')->fetchAll();
$user = current_user();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo page_title('Stock Adjustment'); ?></title>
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
            <a href="products.php">Produk</a>
            <a href="sales.php">Penjualan</a>
            <a href="stock_adjust.php" class="active">Stock Adjustment</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h2>Stock Adjustment</h2>
                <p>Sesuaikan stok produk saat retur, koreksi, atau restock.</p>
            </div>
        </header>
        <?php if ($message): ?><div class="alert error"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($flash = flash('success')): ?><div class="alert success"><?php echo $flash; ?></div><?php endif; ?>
        <section class="panel half">
            <div class="panel-body">
                <h3>Tambah Penyesuaian Stok</h3>
                <form method="post" action="stock_adjust.php">
                    <label>Produk</label>
                    <select name="product_id" required>
                        <option value="">Pilih Produk</option>
                        <?php foreach ($products as $product): ?>
                        <option value="<?php echo $product['id']; ?>"><?php echo sanitize($product['name']) . ' | Stok sekarang: ' . (int)$product['stock']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Perubahan Stok (positif/negatif)</label>
                    <input type="number" name="change_qty" required>
                    <label>Alasan</label>
                    <textarea name="reason" rows="3" required></textarea>
                    <button type="submit" class="btn primary">Simpan Penyesuaian</button>
                </form>
            </div>
        </section>
        <section class="panel">
            <h3>Riwayat Penyesuaian</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Produk</th><th>Perubahan</th><th>Alasan</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php if ($adjustments): ?>
                        <?php foreach ($adjustments as $row): ?>
                        <tr>
                            <td><?php echo sanitize($row['product_name']); ?></td>
                            <td><?php echo ((int)$row['change_qty'] >= 0 ? '+' : '') . (int)$row['change_qty']; ?></td>
                            <td><?php echo sanitize($row['reason']); ?></td>
                            <td><?php echo sanitize($row['adjusted_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">Belum ada penyesuaian stok.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
