<?php
<<<<<<< HEAD
require 'config.php';
login_required();

$id  = (int)($_GET['id'] ?? 0);
$uid = (int)$_SESSION['user']['id'];
=======
require_once 'config.php';
login_required();

$id  = (int)($_GET['id'] ?? 0);
$uid = (int)($_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0);
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
$c   = null;

if ($id > 0) {
    $q = $pdo->prepare("SELECT * FROM contacts WHERE contact_id = ?");
    $q->execute([$id]);
    $c = $q->fetch();
    if (!$c || (!is_admin() && (int)$c['assigned_sales_id'] !== $uid)) {
        die('Akses ditolak atau data tidak ditemukan.');
    }
}

$title = $id ? 'Edit Contact' : 'Tambah Contact';
$salesList = is_admin()
    ? $pdo->query("SELECT user_id, full_name FROM users WHERE account_status = 'Aktif' ORDER BY full_name")->fetchAll()
    : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
<<<<<<< HEAD
    $company = trim($_POST['company_name']);
    $person  = trim($_POST['contact_person']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $city    = trim($_POST['city']);
    $ind     = trim($_POST['industry']);
    $status  = $_POST['lifecycle_status'] ?? 'Prospect';
    $notes   = trim($_POST['notes']);
    $salesId = is_admin() ? (int)($_POST['assigned_sales_id'] ?: $uid) : $uid;
=======
    $ctype    = $_POST['contact_type'] ?? 'Company';
    $company  = trim($_POST['company_name'] ?? '');
    $person   = trim($_POST['contact_person'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $wa       = trim($_POST['whatsapp'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $postal   = trim($_POST['postal_code'] ?? '');
    $country  = trim($_POST['country'] ?? 'Indonesia');
    $website  = trim($_POST['website'] ?? '');
    $ind      = trim($_POST['industry'] ?? '');
    $source   = trim($_POST['source'] ?? '');
    $status   = $_POST['lifecycle_status'] ?? 'Prospect';
    $notes    = trim($_POST['notes'] ?? '');
    $rawSalesId = is_admin() ? (int)($_POST['assigned_sales_id'] ?? $uid) : $uid;
    $salesId    = $rawSalesId > 0 ? $rawSalesId : null;
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb

    if ($id > 0) {
        $stmt = $pdo->prepare("
            UPDATE contacts
<<<<<<< HEAD
            SET company_name = ?, contact_person = ?, email = ?, phone = ?,
                city = ?, industry = ?, lifecycle_status = ?, assigned_sales_id = ?, notes = ?
            WHERE contact_id = ?
        ");
        $stmt->execute([$company, $person, $email, $phone, $city, $ind, $status, $salesId, $notes, $id]);
    } else {
        // Generate contact_code otomatis (CNT-0001, CNT-0002, dst.)
        $nextNum = (int)$pdo->query("SELECT COALESCE(MAX(contact_id), 0) + 1 FROM contacts")->fetchColumn();
        $code = 'CNT-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare("
            INSERT INTO contacts
            (contact_code, company_name, contact_person, email, phone, city, industry, lifecycle_status, assigned_sales_id, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$code, $company, $person, $email, $phone, $city, $ind, $status, $salesId, $notes]);
    }
=======
            SET contact_type = ?, company_name = ?, contact_person = ?, position = ?,
                email = ?, phone = ?, whatsapp = ?, address = ?, city = ?, province = ?,
                postal_code = ?, country = ?, website = ?, industry = ?, source = ?,
                lifecycle_status = ?, assigned_sales_id = ?, notes = ?
            WHERE contact_id = ?
        ");
        $stmt->execute([
            $ctype, $company, $person, $position, $email, $phone, $wa, $address,
            $city, $province, $postal, $country, $website, $ind, $source,
            $status, $salesId, $notes, $id
        ]);
    } else {
        $code = generate_code($pdo, 'contacts', 'contact_code', 'CNT');

        $stmt = $pdo->prepare("
            INSERT INTO contacts
            (contact_code, contact_type, company_name, contact_person, position, email, phone, whatsapp,
             address, city, province, postal_code, country, website, industry, source,
             lifecycle_status, assigned_sales_id, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $code, $ctype, $company, $person, $position, $email, $phone, $wa,
            $address, $city, $province, $postal, $country, $website, $ind, $source,
            $status, $salesId, $notes
        ]);
    }
        
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb

    header('Location: contacts.php');
    exit;
}

require 'header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h3><?= e($title) ?></h3>
        <a href="contacts.php" class="link-more">← Kembali ke Daftar</a>
    </div>

    <form method="post">
        <?php if ($c): ?>
            <div class="field">
                <label>Kode Contact</label>
<<<<<<< HEAD
                <input value="<?= e($c['contact_code']) ?>" disabled style="background:#f1f5f9;font-weight:700">
            </div>
        <?php endif; ?>

        <div class="field">
            <label>Nama Perusahaan *</label>
            <input name="company_name" value="<?= e($c['company_name'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label>Contact Person (PIC)</label>
            <input name="contact_person" value="<?= e($c['contact_person'] ?? '') ?>">
        </div>

        <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($c['email'] ?? '') ?>">
        </div>

        <div class="field">
            <label>Telepon</label>
            <input name="phone" value="<?= e($c['phone'] ?? '') ?>">
        </div>

        <div class="field">
            <label>Kota</label>
            <input name="city" value="<?= e($c['city'] ?? '') ?>">
        </div>

        <div class="field">
            <label>Industri</label>
            <input name="industry" value="<?= e($c['industry'] ?? '') ?>" placeholder="Contoh: Makanan & Minuman, Kosmetik, Farmasi">
        </div>

        <div class="field">
            <label>Status</label>
            <select name="lifecycle_status">
                <?php foreach (['Prospect', 'Customer'] as $st): ?>
                    <option value="<?= $st ?>" <?= (($c['lifecycle_status'] ?? 'Prospect') === $st) ? 'selected' : '' ?>>
                        <?= $st ?>
                    </option>
                <?php endforeach; ?>
            </select>
=======
                <input value="<?= e($c['contact_code']) ?>" disabled class="input-readonly">
            </div>
        <?php endif; ?>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Tipe Contact *</label>
                <select name="contact_type">
                    <?php foreach (['Company', 'Individual'] as $ct): ?>
                        <option value="<?= $ct ?>" <?= (($c['contact_type'] ?? 'Company') === $ct) ? 'selected' : '' ?>>
                            <?= $ct ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Status Lifecycle *</label>
                <select name="lifecycle_status">
                    <?php foreach (['Prospect', 'Customer'] as $st): ?>
                        <option value="<?= $st ?>" <?= (($c['lifecycle_status'] ?? 'Prospect') === $st) ? 'selected' : '' ?>>
                            <?= $st ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="field">
            <label>Nama Perusahaan / Instansi *</label>
            <input name="company_name" value="<?= e($c['company_name'] ?? '') ?>" required>
        </div>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Contact Person (PIC) *</label>
                <input name="contact_person" value="<?= e($c['contact_person'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label>Jabatan (Job Title)</label>
                <input name="position" value="<?= e($c['position'] ?? '') ?>" placeholder="Contoh: Purchasing Manager">
            </div>
        </div>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Telepon *</label>
                <input name="phone" value="<?= e($c['phone'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label>WhatsApp</label>
                <input name="whatsapp" value="<?= e($c['whatsapp'] ?? '') ?>" placeholder="Contoh: 081234567890">
            </div>
        </div>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($c['email'] ?? '') ?>">
            </div>

            <div class="field">
                <label>Website</label>
                <input name="website" value="<?= e($c['website'] ?? '') ?>" placeholder="https://...">
            </div>
        </div>

        <div class="field">
            <label>Alamat Lengkap</label>
            <textarea name="address" rows="2"><?= e($c['address'] ?? '') ?></textarea>
        </div>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Kota</label>
                <input name="city" value="<?= e($c['city'] ?? '') ?>">
            </div>

            <div class="field">
                <label>Provinsi</label>
                <input name="province" value="<?= e($c['province'] ?? '') ?>">
            </div>
        </div>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Kode Pos</label>
                <input name="postal_code" value="<?= e($c['postal_code'] ?? '') ?>">
            </div>

            <div class="field">
                <label>Negara</label>
                <input name="country" value="<?= e($c['country'] ?? 'Indonesia') ?>">
            </div>
        </div>

        <div class="grid-2 mb-0">
            <div class="field">
                <label>Industri</label>
                <input name="industry" value="<?= e($c['industry'] ?? '') ?>" placeholder="Contoh: Makanan & Minuman, Kosmetik">
            </div>

            <div class="field">
                <label>Sumber Contact (Source)</label>
                <input name="source" value="<?= e($c['source'] ?? '') ?>" placeholder="Contoh: Website, Pameran, Referensi">
            </div>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        </div>

        <?php if (is_admin()): ?>
            <div class="field">
                <label>PIC Sales Penanggung Jawab</label>
                <select name="assigned_sales_id">
                    <?php foreach ($salesList as $s): ?>
                        <option value="<?= $s['user_id'] ?>" <?= ((int)($c['assigned_sales_id'] ?? $uid) === (int)$s['user_id']) ? 'selected' : '' ?>>
                            <?= e($s['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="field">
            <label>Catatan</label>
            <textarea name="notes" rows="3"><?= e($c['notes'] ?? '') ?></textarea>
        </div>

        <button class="btn">Simpan Contact</button>
<<<<<<< HEAD
        <a href="contacts.php" class="btn" style="background:#64748b">Batal</a>
    </form>
</div>

<?php require 'footer.php'; ?>
=======
        <a href="contacts.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require 'footer.php'; ?>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
