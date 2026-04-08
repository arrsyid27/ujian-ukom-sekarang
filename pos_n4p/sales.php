<?php
require_once __DIR__ . '/functions.php';
require_login();

$pdo = db_connect();
$message = '';
$action = $_GET['action'] ?? '';
$sale = ['invoice' => '', 'product_id' => '', 'quantity' => '', 'customer_name' => ''];
$products = $pdo->query('SELECT id, name, price, stock FROM products ORDER BY name ASC')->fetchAll();

if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM sales WHERE id = ? LIMIT 1');
    $stmt->execute([$_GET['id']]);
    $sale = $stmt->fetch() ?: $sale;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $invoice = sanitize($_POST['invoice'] ?? '');
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $customer = sanitize($_POST['customer_name'] ?? '');
    $saleId = $_POST['id'] ?? '';

    if ($invoice === '' || $productId <= 0 || $quantity <= 0) {
        $message = 'Invoice, produk dan jumlah wajib diisi.';
    } else {
        $product = $pdo->prepare('SELECT stock, price FROM products WHERE id = ? LIMIT 1');
        $product->execute([$productId]);
        $product = $product->fetch();
        if (!$product) {
            $message = 'Produk tidak ditemukan.';
        } elseif ($quantity > $product['stock']) {
            $message = 'Stok produk tidak mencukupi.';
        } else {
            $total = $product['price'] * $quantity;
            if ($saleId) {
                $stmt = $pdo->prepare('UPDATE sales SET invoice = ?, product_id = ?, quantity = ?, total_price = ?, customer_name = ?, sold_at = NOW() WHERE id = ?');
                $stmt->execute([$invoice, $productId, $quantity, $total, $customer, $saleId]);
                $message = 'Penjualan diperbarui.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO sales (invoice, product_id, quantity, total_price, customer_name, sold_at) VALUES (?, ?, ?, ?, ?, NOW())');
                $stmt->execute([$invoice, $productId, $quantity, $total, $customer]);
            }
            $stmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
            $stmt->execute([$quantity, $productId]);
            redirect('sales.php');
        }
    }
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT product_id, quantity FROM sales WHERE id = ? LIMIT 1');
    $stmt->execute([$_GET['id']]);
    $row = $stmt->fetch();
    if ($row) {
        $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?')->execute([$row['quantity'], $row['product_id']]);
        $pdo->prepare('DELETE FROM sales WHERE id = ?')->execute([$_GET['id']]);
        flash('success', 'Data penjualan berhasil dihapus dan stok dikembalikan.');
    }
    redirect('sales.php');
}

$sales = $pdo->query('SELECT s.*, p.name AS product_name FROM sales s JOIN products p ON s.product_id = p.id ORDER BY s.sold_at DESC')->fetchAll();
$user = current_user();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo page_title('Penjualan'); ?></title>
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
            <a href="sales.php" class="active">Penjualan</a>
            <a href="stock_adjust.php">Stock Adjustment</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h2>Kelola Penjualan</h2>
                <p>Tambah, edit, atau hapus transaksi penjualan.</p>
            </div>
        </header>
        <?php if ($message): ?><div class="alert error"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($flash = flash('success')): ?><div class="alert success"><?php echo $flash; ?></div><?php endif; ?>
        <section class="panel half">
            <div class="panel-body">
                <h3><?php echo $action === 'edit' ? 'Edit Penjualan' : 'Tambah Penjualan'; ?></h3>
                <form method="post" action="sales.php">
                    <input type="hidden" name="id" value="<?php echo sanitize($sale['id'] ?? ''); ?>">
                    <label>Invoice</label>
                    <input type="text" name="invoice" value="<?php echo sanitize($sale['invoice']); ?>" required>
                    <label>Produk</label>
                    <select name="product_id" required>
                        <option value="">Pilih Produk</option>
                        <?php foreach ($products as $item): ?>
                            <option value="<?php echo $item['id']; ?>" <?php echo ($item['id'] == ($sale['product_id'] ?? '')) ? 'selected' : ''; ?>><?php echo sanitize($item['name']) . ' | Stok: ' . (int)$item['stock']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Jumlah</label>
                    <input type="number" name="quantity" value="<?php echo sanitize($sale['quantity']); ?>" required>
                    <label>Nama Pelanggan (opsional)</label>
                    <input type="text" name="customer_name" value="<?php echo sanitize($sale['customer_name']); ?>">
                    <button type="submit" class="btn primary"><?php echo $action === 'edit' ? 'Perbarui Penjualan' : 'Simpan Penjualan'; ?></button>
                </form>
            </div>
        </section>
        <section class="panel">
            <h3>Daftar Penjualan</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Invoice</th><th>Produk</th><th>Qty</th><th>Total</th><th>Pelanggan</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php if ($sales): ?>
                        <?php foreach ($sales as $item): ?>
                        <tr>
                            <td><?php echo sanitize($item['invoice']); ?></td>
                            <td><?php echo sanitize($item['product_name']); ?></td>
                            <td><?php echo (int)$item['quantity']; ?></td>
                            <td><?php echo format_currency($item['total_price']); ?></td>
                            <td><?php echo sanitize($item['customer_name']); ?></td>
                            <td><?php echo sanitize($item['sold_at']); ?></td>
                            <td>
                                <a class="btn small" href="sales.php?action=edit&id=<?php echo $item['id']; ?>">Edit</a>
                                <a class="btn danger small" href="sales.php?action=delete&id=<?php echo $item['id']; ?>" onclick="return confirm('Hapus data penjualan ini?');">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7">Belum ada transaksi penjualan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
