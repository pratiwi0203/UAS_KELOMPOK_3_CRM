<?php
<<<<<<< HEAD
require 'config.php';
admin_required();
$title = 'Kelola Pengguna';

$edit = null;
if (isset($_GET['edit'])) {
    $q = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId !== (int)$_SESSION['user']['id']) {
        $pdo->prepare("DELETE FROM users WHERE user_id = ?")->execute([$delId]);
    }
    header('Location: users.php');
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['user_id'] ?? 0);
    $fullName = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $role     = $_POST['role'];
    $status   = $_POST['account_status'];
    $pass     = $_POST['password'] ?? '';

    try {
        if ($id > 0) {
            if ($pass !== '') {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET full_name=?, username=?, email=?, phone=?, role=?, account_status=?, password_hash=? WHERE user_id=?")
                    ->execute([$fullName, $username, $email, $phone, $role, $status, $hash, $id]);
            } else {
                $pdo->prepare("UPDATE users SET full_name=?, username=?, email=?, phone=?, role=?, account_status=? WHERE user_id=?")
                    ->execute([$fullName, $username, $email, $phone, $role, $status, $id]);
            }
        } else {
            $hash = password_hash($pass ?: 'sales123', PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (full_name, username, email, phone, password_hash, role, account_status) VALUES (?, ?, ?, ?, ?, ?, ?)")
                ->execute([$fullName, $username, $email, $phone, $hash, $role, $status]);
        }
        header('Location: users.php');
        exit;
    } catch (PDOException $e) {
        $msg = 'Username sudah digunakan atau data tidak valid.';
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
require 'header.php';
?>
<style>
    .pw-wrap { position: relative; display: flex; align-items: center; }
    .pw-wrap input { width: 100%; padding-right: 75px; }
    .pw-toggle {
        position: absolute; right: 10px; background: none; border: none;
        color: #1e40af; font-size: 12px; font-weight: 600; cursor: pointer;
    }
</style>

<div class="panel">
    <h3><?= $edit ? 'Edit Pengguna' : 'Tambah Akun Pengguna (Admin / Sales)' ?></h3>
    <?php if ($msg) echo '<p style="color:red">' . e($msg) . '</p>'; ?>
    <form method="post">
        <input type="hidden" name="user_id" value="<?= e($edit['user_id'] ?? 0) ?>">
        <div class="field"><label>Nama Lengkap *</label><input name="full_name" value="<?= e($edit['full_name'] ?? '') ?>" required></div>
        <div class="field"><label>Username *</label><input name="username" value="<?= e($edit['username'] ?? '') ?>" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></div>
        <div class="field"><label>No. Telepon</label><input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
        <div class="field">
            <label>Password <?= $edit ? '(Kosongkan jika tidak diubah)' : '(Default: sales123)' ?></label>
            <div class="pw-wrap">
                <input id="pwUser" type="password" name="password" <?= $edit ? '' : 'required' ?>>
                <button type="button" class="pw-toggle" onclick="togglePw('pwUser', this)">Lihat</button>
            </div>
        </div>
        <div class="field">
            <label>Role *</label>
            <select name="role">
                <?php foreach (['Sales', 'Admin'] as $r): ?>
                    <option value="<?= $r ?>" <?= (($edit['role'] ?? 'Sales') === $r) ? 'selected' : '' ?>><?= $r ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label>Status Akun *</label>
            <select name="account_status">
                <?php foreach (['Aktif', 'Nonaktif'] as $st): ?>
                    <option value="<?= $st ?>" <?= (($edit['account_status'] ?? 'Aktif') === $st) ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn">Simpan Pengguna</button>
        <?php if ($edit): ?><a class="btn" href="users.php" style="background:#667">Batal</a><?php endif; ?>
    </form>
</div>

<div class="panel">
    <h3>Daftar Pengguna</h3>
    <div class="tablewrap">
        <table>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Role</th>
                <th>Status</th>
                <th>Login Terakhir</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['email'] ?? '-') ?></td>
                    <td><?= e($u['phone'] ?? '-') ?></td>
                    <td><b><?= e($u['role']) ?></b></td>
                    <td><?= e($u['account_status']) ?></td>
                    <td><?= e($u['last_login'] ?? '-') ?></td>
                    <td>
                        <a href="users.php?edit=<?= $u['user_id'] ?>">Edit</a>
                        <?php if ($u['user_id'] != $_SESSION['user']['id']): ?>
                            | <a href="users.php?delete=<?= $u['user_id'] ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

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
require_once 'config.php';
admin_required();
$title = 'Manajemen Users';

$uid = (int)$_SESSION['user']['id'];
$msg = '';
$err = '';

// Hapus user (tidak bisa menghapus akun sendiri atau admin utama)
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId === $uid) {
        $err = 'Anda tidak dapat menghapus akun yang sedang digunakan.';
    } else {
        $pdo->prepare("DELETE FROM users WHERE user_id = ? AND username != 'admin'")->execute([$delId]);
        header('Location: users.php?msg=deleted');
        exit;
    }
}

// Toggle status Aktif / Nonaktif
if (isset($_GET['toggle'])) {
    $togId = (int)$_GET['toggle'];
    if ($togId !== $uid) {
        $pdo->prepare("
            UPDATE users
            SET account_status = IF(account_status = 'Aktif', 'Nonaktif', 'Aktif')
            WHERE user_id = ? AND username != 'admin'
        ")->execute([$togId]);
        header('Location: users.php?msg=updated');
        exit;
    }
}

// Tambah atau Edit User via Form
$editUser = null;
if (isset($_GET['edit'])) {
    $stmtE = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmtE->execute([(int)$_GET['edit']]);
    $editUser = $stmtE->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editId   = (int)($_POST['user_id'] ?? 0);
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $role     = in_array($_POST['role'] ?? '', ['Admin', 'Sales'], true) ? $_POST['role'] : 'Sales';
    $status   = in_array($_POST['account_status'] ?? '', ['Aktif', 'Nonaktif'], true) ? $_POST['account_status'] : 'Aktif';
    $password = $_POST['password'] ?? '';

    if ($fullName === '' || $username === '') {
        $err = 'Nama lengkap dan username wajib diisi.';
    } else {
        // Cek duplikasi username
        $cek = $pdo->prepare("SELECT user_id FROM users WHERE username = ? AND user_id != ?");
        $cek->execute([$username, $editId]);
        if ($cek->fetch()) {
            $err = 'Username sudah digunakan oleh pengguna lain.';
        } elseif ($editId > 0) {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET full_name = ?, username = ?, email = ?, phone = ?, role = ?, account_status = ?, password_hash = ?
                    WHERE user_id = ?
                ");
                $stmt->execute([$fullName, $username, $email, $phone, $role, $status, $hash, $editId]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET full_name = ?, username = ?, email = ?, phone = ?, role = ?, account_status = ?
                    WHERE user_id = ?
                ");
                $stmt->execute([$fullName, $username, $email, $phone, $role, $status, $editId]);
            }
            header('Location: users.php?msg=saved');
            exit;
        } else {
            if ($password === '') {
                $err = 'Password wajib diisi untuk pengguna baru.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    INSERT INTO users (full_name, username, email, phone, password_hash, role, account_status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$fullName, $username, $email, $phone, $hash, $role, $status]);
                header('Location: users.php?msg=added');
                exit;
            }
        }
    }
}

if (isset($_GET['msg'])) {
    $mapMsg = [
        'added'   => '✅ Pengguna baru berhasil ditambahkan.',
        'saved'   => '✅ Data pengguna berhasil diperbarui.',
        'updated' => '✅ Status akun pengguna berhasil diubah.',
        'deleted' => '🗑️ Pengguna berhasil dihapus.',
    ];
    $msg = $mapMsg[$_GET['msg']] ?? '';
}

$search = trim($_GET['q'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');

$sql = "
    SELECT u.*,
           (SELECT COUNT(*) FROM leads l WHERE l.assigned_sales_id = u.user_id) AS total_leads,
           (SELECT COALESCE(SUM(l.estimated_value), 0) FROM leads l WHERE l.assigned_sales_id = u.user_id AND l.pipeline_status = 'Won') AS total_won_value
    FROM users u
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $sql .= " AND (u.full_name LIKE ? OR u.username LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like, $like);
}
if ($roleFilter !== '') {
    $sql .= " AND u.role = ?";
    $params[] = $roleFilter;
}

$sql .= " ORDER BY u.role ASC, u.full_name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

require 'header.php';
?>

<div class="page-head">
    <div>
        <h1>👥 Manajemen Users</h1>
        <p>Kelola akun Administrator dan tim Sales PT Wangsa Jatra Lestari</p>
    </div>
    <?php if ($editUser): ?>
        <a href="users.php" class="btn btn-secondary">+ Mode Tambah User Baru</a>
    <?php endif; ?>
</div>

<?php if ($msg !== ''): ?>
    <div class="alert-success-box"><?= e($msg) ?></div>
<?php endif; ?>

<?php if ($err !== ''): ?>
    <div class="alert-danger-box"><?= e($err) ?></div>
<?php endif; ?>

<div class="grid-user-layout">
    <!-- Form Tambah / Edit User -->
    <div class="panel mb-0">
        <div class="panel-head">
            <h3><?= $editUser ? '✏️ Edit Pengguna' : '➕ Tambah Pengguna Baru' ?></h3>
            <?php if ($editUser): ?>
                <a href="users.php" class="link-more">Batal Edit</a>
            <?php endif; ?>
        </div>

        <form method="post">
            <input type="hidden" name="user_id" value="<?= (int)($editUser['user_id'] ?? 0) ?>">

            <div class="field">
                <label>Nama Lengkap *</label>
                <input type="text" name="full_name" value="<?= e($editUser['full_name'] ?? '') ?>" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="field">
                <label>Username Login *</label>
                <input type="text" name="username" value="<?= e($editUser['username'] ?? '') ?>" placeholder="Contoh: budi.sales" <?= ($editUser['username'] ?? '') === 'admin' ? 'readonly class="input-readonly"' : '' ?> required>
            </div>

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($editUser['email'] ?? '') ?>" placeholder="budi@wajatricorp.co.id">
            </div>

            <div class="field">
                <label>No. Telepon / WhatsApp</label>
                <input type="text" name="phone" value="<?= e($editUser['phone'] ?? '') ?>" placeholder="0812xxxxxxxx">
            </div>

            <div class="field">
                <label>Role Akses *</label>
                <select name="role">
                    <option value="Sales" <?= (($editUser['role'] ?? 'Sales') === 'Sales') ? 'selected' : '' ?>>Sales</option>
                    <option value="Admin" <?= (($editUser['role'] ?? '') === 'Admin') ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <div class="field">
                <label>Status Akun *</label>
                <select name="account_status">
                    <option value="Aktif" <?= (($editUser['account_status'] ?? 'Aktif') === 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                    <option value="Nonaktif" <?= (($editUser['account_status'] ?? '') === 'Nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>

            <div class="field">
                <label>Password <?= $editUser ? '(Kosongkan jika tidak diubah)' : '*' ?></label>
                <input type="password" name="password" placeholder="<?= $editUser ? '••••••••' : 'Minimal 6 karakter' ?>" <?= $editUser ? '' : 'required' ?>>
            </div>

            <button type="submit" class="btn btn-block">
                <?= $editUser ? 'Simpan Perubahan' : 'Simpan User Baru' ?>
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Pengguna -->
    <div class="panel mb-0">
        <div class="panel-head">
            <h3>📋 Daftar Pengguna (<?= count($users) ?>)</h3>
        </div>

        <form method="get" class="bar filter-bar">
            <div class="filter-group">
                <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari nama, username, email..." class="filter-input">
                <select name="role" class="filter-select">
                    <option value="">Semua Role</option>
                    <option value="Admin" <?= $roleFilter === 'Admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="Sales" <?= $roleFilter === 'Sales' ? 'selected' : '' ?>>Sales</option>
                </select>
                <button class="btn" type="submit">Filter</button>
                <?php if ($search !== '' || $roleFilter !== ''): ?>
                    <a href="users.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="tablewrap">
            <table>
                <tr>
                    <th>Pengguna</th>
                    <th>Kontak</th>
                    <th>Role</th>
                    <th>Performa</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Aksi</th>
                </tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="sales-avatar user-avatar-sm">
                                    <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <b><?= e($u['full_name']) ?></b><br>
                                    <small class="text-muted-sm">@<?= e($u['username']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?= e($u['phone'] ?: '-') ?><br>
                            <small class="text-muted-sm"><?= e($u['email'] ?: '') ?></small>
                        </td>
                        <td>
                            <span class="badge <?= $u['role'] === 'Admin' ? 'Contacted' : 'New' ?>">
                                <?= e($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <b><?= (int)$u['total_leads'] ?></b> Leads<br>
                            <small class="sales-omzet-text">Rp <?= number_format($u['total_won_value'], 0, ',', '.') ?></small>
                        </td>
                        <td>
                            <span class="badge <?= $u['account_status'] === 'Aktif' ? 'Won' : 'Lost' ?>">
                                <?= e($u['account_status']) ?>
                            </span>
                        </td>
                        <td>
                            <small class="text-muted-sm">
                                <?= $u['last_login'] ? date('d M Y H:i', strtotime($u['last_login'])) : 'Belum pernah' ?>
                            </small>
                        </td>
                        <td>
                            <a href="users.php?edit=<?= $u['user_id'] ?>">Edit</a>
                            <?php if ((int)$u['user_id'] !== $uid && $u['username'] !== 'admin'): ?>
                                | <a href="users.php?toggle=<?= $u['user_id'] ?>"><?= $u['account_status'] === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></a>
                                | <a href="users.php?delete=<?= $u['user_id'] ?>" onclick="return confirm('Hapus pengguna <?= e($u['full_name']) ?>?')" class="text-danger">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$users): ?>
                    <tr><td colspan="7" class="empty">Tidak ada data pengguna yang sesuai filter.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
<?php require 'footer.php'; ?>