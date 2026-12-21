<?php
<<<<<<< HEAD
require 'config.php';
login_required();
$title = 'Profil Saya';

$uid = (int)($_SESSION['user']['id'] ?? 0);
=======
require_once 'config.php';
login_required();
$title = 'Profil Saya';

$uid = (int)$_SESSION['user']['id'];
$msg = '';
$err = '';

>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$uid]);
$me = $stmt->fetch();

<<<<<<< HEAD
if (!$me) {
    $me = $pdo->query("SELECT * FROM users LIMIT 1")->fetch();
    $uid = (int)($me['user_id'] ?? 1);
}

$msg = '';
$err = '';

if (isset($_GET['hapus_foto'])) {
    if (!empty($me['avatar']) && file_exists(__DIR__ . '/' . $me['avatar'])) {
        @unlink(__DIR__ . '/' . $me['avatar']);
    }
    $pdo->prepare("UPDATE users SET avatar = NULL WHERE user_id = ?")->execute([$uid]);
    $_SESSION['user']['avatar'] = '';
    header('Location: profile.php?deleted=1');
    exit;
}

if (isset($_GET['deleted'])) {
    $msg = 'Foto profil berhasil dihapus.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName   = trim($_POST['full_name'] ?? $me['full_name']);
    $username   = trim($_POST['username'] ?? $me['username']);
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $newPass    = $_POST['new_password'] ?? '';
    $color      = $_POST['avatar_color'] ?? '#dbeafe';
    $avatarPath = $me['avatar'] ?? null;

    if (!empty($_FILES['avatar_file']['name'])) {
        $file    = $_FILES['avatar_file'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            $err = 'Format foto harus JPG, PNG, atau WEBP.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $err = 'Ukuran foto maksimal 2 MB.';
        } elseif ($file['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/assets/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            if (!empty($avatarPath) && file_exists(__DIR__ . '/' . $avatarPath)) {
                @unlink(__DIR__ . '/' . $avatarPath);
            }
            $newName = 'avatar_' . $uid . '_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newName)) {
                $avatarPath = 'assets/uploads/' . $newName;
            }
        }
    }

    if ($err === '') {
        try {
            if ($newPass !== '') {
                $hash = password_hash($newPass, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET full_name=?, username=?, email=?, phone=?, avatar=?, password_hash=? WHERE user_id=?")
                    ->execute([$fullName, $username, $email, $phone, $avatarPath, $hash, $uid]);
            } else {
                $pdo->prepare("UPDATE users SET full_name=?, username=?, email=?, phone=?, avatar=? WHERE user_id=?")
                    ->execute([$fullName, $username, $email, $phone, $avatarPath, $uid]);
            }

            $_SESSION['user']['name']   = $fullName;
            $_SESSION['user']['color']  = $color;
            $_SESSION['user']['avatar'] = $avatarPath ?? '';

            $msg = 'Profil dan foto berhasil disimpan!';
            $stmt->execute([$uid]);
            $me = $stmt->fetch();
        } catch (PDOException $e) {
            $err = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
}

$curColor = $_SESSION['user']['color'] ?? '#dbeafe';
$hasPhoto = !empty($me['avatar']) && file_exists(__DIR__ . '/' . $me['avatar']);
=======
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

>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
require 'header.php';
?>

<div class="page-head">
    <div>
<<<<<<< HEAD
        <h1>👤 Pengaturan Profil Personal</h1>
        <p>Ganti foto profil, informasi akun, dan kata sandi Anda</p>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 300px 1fr;">
    <div class="panel" style="text-align:center;">
        <label for="inputAvatarFile" style="cursor:pointer;display:inline-block">
            <div id="avatarPreviewBox" style="width:105px;height:105px;border-radius:50%;background:<?= e($curColor) ?>;color:#1e3a8a;font-size:38px;font-weight:800;display:flex;align-items:center;justify-content:center;margin:10px auto 12px;border:3px solid #fff;box-shadow:0 4px 14px rgba(0,0,0,0.12);overflow:hidden">
                <?php if ($hasPhoto): ?>
                    <img src="<?= e($me['avatar']) ?>" alt="PP" style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                    <?= strtoupper(substr($me['full_name'] ?? 'A', 0, 1)) ?>
                <?php endif; ?>
            </div>
            <span style="display:inline-block;background:#1d4ed8;color:#fff;font-size:11px;font-weight:600;padding:4px 12px;border-radius:99px;margin-bottom:10px">📷 Pilih Foto</span>
        </label>

        <?php if ($hasPhoto): ?>
            <div style="margin-bottom:10px">
                <a href="profile.php?hapus_foto=1" onclick="return confirm('Hapus foto profil?')" style="font-size:11px;color:#dc2626;text-decoration:none;font-weight:600">🗑 Hapus Foto</a>
            </div>
        <?php endif; ?>

        <h3 style="font-size:17px;color:#0f172a"><?= e($me['full_name'] ?? '') ?></h3>
        <p style="font-size:13px;color:#64748b;margin:4px 0 12px">@<?= e($me['username'] ?? '') ?></p>
        <span class="badge Qualified"><?= e($me['role'] ?? 'Admin') ?></span>

        <hr style="border:0;border-top:1px solid #f1f5f9;margin:18px 0">
        <div style="text-align:left;font-size:12px;color:#475569;line-height:1.9">
            <div>📧 <?= e(!empty($me['email']) ? $me['email'] : '-') ?></div>
            <div>📱 <?= e(!empty($me['phone']) ? $me['phone'] : '-') ?></div>
            <div>🕒 Login terakhir:<br><b><?= e(!empty($me['last_login']) ? $me['last_login'] : 'Baru saja') ?></b></div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h3>✏️ Edit Informasi & Foto Profil</h3></div>

        <?php if ($msg): ?>
            <div style="padding:12px 16px;background:#dcfce7;color:#15803d;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600">✅ <?= e($msg) ?></div>
        <?php endif; ?>
        <?php if ($err): ?>
            <div style="padding:12px 16px;background:#fee2e2;color:#b91c1c;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600">⚠️ <?= e($err) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="field">
                <label>Upload Foto Profil (JPG / PNG / WEBP, Maks. 2MB)</label>
                <input id="inputAvatarFile" type="file" name="avatar_file" accept="image/jpeg,image/png,image/webp" onchange="previewAvatar(this)" style="padding:8px;background:#f8fafc">
            </div>
            <div class="field"><label>Nama Lengkap *</label><input name="full_name" value="<?= e($me['full_name'] ?? '') ?>" required></div>
            <div class="field"><label>Username *</label><input name="username" value="<?= e($me['username'] ?? '') ?>" required></div>
            <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($me['email'] ?? '') ?>"></div>
            <div class="field"><label>Nomor Telepon / WhatsApp</label><input name="phone" value="<?= e($me['phone'] ?? '') ?>"></div>
            <div class="field">
                <label>Warna Latar Inisial (Jika Tanpa Foto)</label>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:4px">
                    <?php foreach (['#dbeafe' => 'Biru', '#dcfce7' => 'Hijau', '#fef3c7' => 'Kuning', '#fce7f3' => 'Pink', '#e0e7ff' => 'Indigo'] as $hex => $lbl): ?>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:500">
                            <input type="radio" name="avatar_color" value="<?= $hex ?>" <?= $curColor === $hex ? 'checked' : '' ?> style="width:auto">
                            <span style="display:inline-block;width:18px;height:18px;border-radius:50%;background:<?= $hex ?>;border:1px solid #94a3b8"></span><?= $lbl ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="field">
                <label>Password Baru (Kosongkan jika tidak ingin mengganti)</label>
                <div style="position:relative;display:flex;align-items:center">
                    <input id="pwProf" type="password" name="new_password" placeholder="Ketik password baru..." style="padding-right:75px">
                    <button type="button" onclick="togglePwProf()" id="btnPwProf" style="position:absolute;right:12px;background:none;border:none;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer">Lihat</button>
                </div>
            </div>
            <button class="btn" type="submit">Simpan Perubahan Profil</button>
=======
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
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        </form>
    </div>
</div>

<<<<<<< HEAD
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreviewBox').innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function togglePwProf() {
    const inp = document.getElementById('pwProf');
    const btn = document.getElementById('btnPwProf');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    btn.textContent = inp.type === 'password' ? 'Lihat' : 'Sembunyi';
}
</script>

=======
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
<?php require 'footer.php'; ?>