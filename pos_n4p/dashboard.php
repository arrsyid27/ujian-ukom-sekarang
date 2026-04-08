<?php
require_once __DIR__ . '/functions.php';
require_login();

$pdo = db_connect();
$totalProducts = count_rows('products');
$totalSales = count_rows('sales');
$totalStock = count_stock();

$stmt = $pdo->query('SELECT s.id, s.invoice, p.name AS product_name, s.quantity, s.total_price, s.sold_at FROM sales s JOIN products p ON s.product_id = p.id ORDER BY s.sold_at DESC LIMIT 5');
$recentSales = $stmt->fetchAll();
$user = current_user();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo page_title('Dashboard'); ?></title>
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
            <a href="dashboard.php" class="<?php echo get_nav_active('dashboard.php'); ?>">Dashboard</a>
            <a href="products.php" class="<?php echo get_nav_active('products.php'); ?>">Produk</a>
            <a href="sales.php" class="<?php echo get_nav_active('sales.php'); ?>">Penjualan</a>
            <a href="stock_adjust.php" class="<?php echo get_nav_active('stock_adjust.php'); ?>">Stock Adjustment</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang, <?php echo sanitize($user['full_name']); ?></p>
            </div>
        </header>
        <section class="cards">
            <article class="card">
                <h3>Produk</h3>
                <p><?php echo $totalProducts; ?></p>
            </article>
            <article class="card">
                <h3>Penjualan</h3>
                <p><?php echo $totalSales; ?></p>
            </article>
            <article class="card">
                <h3>Total Stock</h3>
                <p><?php echo $totalStock; ?></p>
            </article>
        </section>
        <section class="panel">
            <h3>Penjualan Terakhir</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Invoice</th><th>Produk</th><th>Qty</th><th>Total</th><th>Tanggal</th></tr>
                    </thead>
                    <tbody>
                    <?php if ($recentSales): ?>
                        <?php foreach ($recentSales as $sale): ?>
                        <tr>
                            <td><?php echo sanitize($sale['invoice']); ?></td>
                            <td><?php echo sanitize($sale['product_name']); ?></td>
                            <td><?php echo (int)$sale['quantity']; ?></td>
                            <td><?php echo format_currency($sale['total_price']); ?></td>
                            <td><?php echo sanitize($sale['sold_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">Belum ada penjualan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
