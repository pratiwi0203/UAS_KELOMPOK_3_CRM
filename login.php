<?php
<<<<<<< HEAD
require 'config.php';
=======
require_once 'config.php';

>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

<<<<<<< HEAD
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $pdo->prepare("SELECT * FROM users WHERE username = ? AND account_status = 'Aktif'");
    $q->execute([trim($_POST['username'])]);
    $u = $q->fetch();

    $inputPass = $_POST['password'];
    $isHashValid  = $u && password_verify($inputPass, $u['password_hash']);
    $isPlainValid = $u && ($inputPass === $u['password_hash']);

    if ($isHashValid || $isPlainValid) {
        // Jika diisi teks biasa dari phpMyAdmin, otomatis amankan menjadi hash di database
        if ($isPlainValid) {
            $newHash = password_hash($inputPass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?")->execute([$newHash, $u['user_id']]);
        }

        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?")->execute([$u['user_id']]);
        $_SESSION['user'] = [
            'id'   => $u['user_id'],
            'name' => $u['full_name'],
            'role' => $u['role']
        ];
        header('Location: index.php');
        exit;
    }
    $err = 'Username atau password salah atau akun nonaktif.';
}
=======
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
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
<<<<<<< HEAD
    <title>Login WJL CRM</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .pw-wrap { position: relative; display: flex; align-items: center; }
        .pw-wrap input { width: 100%; padding-right: 65px; }
        .pw-toggle {
            position: absolute; right: 10px; background: none; border: none;
            color: #1e40af; font-size: 12px; font-weight: 600; cursor: pointer;
        }
    </style>
</head>
<body class="login">
    <form class="loginbox" method="post">
        <h2>WJL Packaging CRM</h2>
        <p>PT Wangsa Jatra Lestari · Three Serangkai Group</p>
        <?php if ($err) echo '<p style="color:red">' . e($err) . '</p>'; ?>
        <div class="field">
            <label>Username</label>
            <input name="username" required>
        </div>
        <div class="field">
            <label>Password</label>
            <div class="pw-wrap">
                <input id="pwLogin" name="password" type="password" required>
                <button type="button" class="pw-toggle" onclick="togglePw('pwLogin', this)">Lihat</button>
            </div>
        </div>
        <button class="btn" style="width:100%">Masuk</button>
    </form>

    <script>
    function togglePw(id, btn) {
        const inp = document.getElementById(id);
        if (inp.type === 'password') {
            inp.type = 'text';
            btn.textContent = 'Sembunyi';
        } else {
            inp.type = 'password';
            btn.textContent = 'Lihat';
        }
    }
    </script>
=======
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
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
</body>
</html>