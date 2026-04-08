<?php
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $message = 'Username dan password wajib diisi.';
    } else {
        $user = get_user_by_username($username);
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            redirect('dashboard.php');
        }
        $message = 'Login gagal. Periksa kembali username dan password.';
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo page_title('Login'); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h1>Masuk ke <?php echo APP_NAME; ?></h1>
        <?php if ($message): ?><div class="alert error"><?php echo $message; ?></div><?php endif; ?>
        <form method="post" action="">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo isset($username) ? sanitize($username) : ''; ?>" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" class="btn primary">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Buat akun baru</a></p>
    </div>
</div>
</body>
</html>
