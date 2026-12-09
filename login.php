<?php
require_once 'config.php';

if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['account_status'] !== 'Aktif') {
            $error = 'Akun Anda berstatus Nonaktif. Hubungi Administrator.';
        } else {
            $_SESSION['user'] = [
                'id'       => (int)$user['user_id'],
                'name'     => $user['full_name'],
                'username' => $user['username'],
                'role'     => $user['role'],
                'color'    => '#dbeafe',
            ];
            $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?")->execute([$user['user_id']]);
            header('Location: index.php');
            exit;
        }
    } else {
        $error = 'Username atau password salah.';
    }
}

$hasLogo = file_exists(__DIR__ . '/assets/logo.png');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | Mini CRM WAJATRI</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-brand">
            <?php if ($hasLogo): ?>
                <img src="assets/logo.png" alt="Logo WAJATRI" class="login-logo-img">
                <div class="login-title-text">WAJATRI</div>
            <?php else: ?>
                <div class="brand-logo login-logo"><span>W</span> WAJATRI</div>
            <?php endif; ?>
            <div class="login-company">PT Wangsa Jatra Lestari</div>
            <div class="login-app">Mini CRM — Packaging Solutions</div>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert-danger-box"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="field">
                <label>Username</label>
                <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="field">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-block login-btn">Masuk ke Sistem</button>
        </form>

    </div>
</body>
</html>