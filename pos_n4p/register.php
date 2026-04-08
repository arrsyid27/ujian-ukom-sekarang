<?php
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $username === '' || !$email || $password === '' || $confirm === '') {
        $message = 'Semua bidang harus diisi dengan benar.';
    } elseif ($password !== $confirm) {
        $message = 'Password dan konfirmasi tidak cocok.';
    } elseif (get_user_by_username($username)) {
        $message = 'Username sudah digunakan. Pilih yang lain.';
    } else {
        $pdo = db_connect();
        $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, full_name, email, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $full_name, $email]);
        flash('success', 'Akun berhasil dibuat. Silakan login.');
        redirect('index.php');
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo page_title('Daftar Akun'); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h1>Buat Akun <?php echo APP_SHORT; ?></h1>
        <?php if ($message): ?><div class="alert error"><?php echo $message; ?></div><?php endif; ?>
        <form method="post" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="full_name" value="<?php echo isset($full_name) ? sanitize($full_name) : ''; ?>" required>
            <label>Username</label>
            <input type="text" name="username" value="<?php echo isset($username) ? sanitize($username) : ''; ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo isset($email) ? sanitize($email) : ''; ?>" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" required>
            <button type="submit" class="btn primary">Buat Akun</button>
        </form>
        <p>Sudah punya akun? <a href="index.php">Login sekarang</a></p>
    </div>
</div>
</body>
</html>
