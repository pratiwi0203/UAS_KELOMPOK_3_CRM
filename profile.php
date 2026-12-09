<?php
require_once 'config.php';
login_required();
$title = 'Profil Saya';

$uid = (int)$_SESSION['user']['id'];
$msg = '';
$err = '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$uid]);
$me = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'profile';

    if ($action === 'profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');

        if ($fullName === '') {
            $err = 'Nama lengkap tidak boleh kosong.';
        } else {
            $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE user_id = ?")
                ->execute([$fullName, $email, $phone, $uid]);

            $_SESSION['user']['name'] = $fullName;
            $msg = '✅ Informasi profil berhasil diperbarui.';
        }
    } elseif ($action === 'password') {
        $oldPass = $_POST['old_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $cnfPass = $_POST['confirm_password'] ?? '';

        if (!password_verify($oldPass, $me['password_hash'])) {
            $err = 'Password lama tidak sesuai.';
        } elseif (strlen($newPass) < 6) {
            $err = 'Password baru minimal 6 karakter.';
        } elseif ($newPass !== $cnfPass) {
            $err = 'Konfirmasi password baru tidak cocok.';
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?")->execute([$hash, $uid]);
            $msg = '✅ Password berhasil diubah.';
        }
    }

    // Refresh data terbaru
    $stmt->execute([$uid]);
    $me = $stmt->fetch();
}

require 'header.php';
?>

<div class="page-head">
    <div>
        <h1>👤 Profil & Keamanan Akun</h1>
        <p>Perbarui data diri dan kata sandi akun Anda</p>
    </div>
</div>

<?php if ($msg !== ''): ?>
    <div class="alert-success-box"><?= e($msg) ?></div>
<?php endif; ?>

<?php if ($err !== ''): ?>
    <div class="alert-danger-box"><?= e($err) ?></div>
<?php endif; ?>

<div class="grid-2">
    <div class="panel mb-0">
        <div class="panel-head">
            <h3>📝 Informasi Pribadi</h3>
            <span class="badge <?= $me['role'] === 'Admin' ? 'Contacted' : 'New' ?>"><?= e($me['role']) ?></span>
        </div>

        <form method="post">
            <input type="hidden" name="action" value="profile">

            <div class="field">
                <label>Username</label>
                <input value="<?= e($me['username']) ?>" disabled class="input-readonly">
            </div>

            <div class="field">
                <label>Nama Lengkap *</label>
                <input type="text" name="full_name" value="<?= e($me['full_name']) ?>" required>
            </div>

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($me['email'] ?? '') ?>">
            </div>

            <div class="field">
                <label>No. Telepon / WhatsApp</label>
                <input type="text" name="phone" value="<?= e($me['phone'] ?? '') ?>">
            </div>

            <button type="submit" class="btn">Simpan Perubahan Profil</button>
        </form>
    </div>

    <div class="panel mb-0">
        <div class="panel-head">
            <h3>🔒 Ubah Password</h3>
        </div>

        <form method="post">
            <input type="hidden" name="action" value="password">

            <div class="field">
                <label>Password Saat Ini *</label>
                <input type="password" name="old_password" required>
            </div>

            <div class="field">
                <label>Password Baru * (Minimal 6 karakter)</label>
                <input type="password" name="new_password" required>
            </div>

            <div class="field">
                <label>Ulangi Password Baru *</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-secondary">Perbarui Password</button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>