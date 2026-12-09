<?php
require_once 'config.php';
login_required();

$id  = (int)($_GET['id'] ?? 0);
$uid = (int)$_SESSION['user']['id'];
$ld  = null;

if ($id > 0) {
    $q = $pdo->prepare("SELECT * FROM leads WHERE lead_id = ?");
    $q->execute([$id]);
    $ld = $q->fetch();
    if (!$ld || (!is_admin() && (int)$ld['assigned_sales_id'] !== $uid)) {
        die('Akses ditolak atau data tidak ditemukan.');
    }
}

$title = $id ? 'Edit Lead' : 'Tambah Lead Baru';

if (is_admin()) {
    $contacts = $pdo->query("SELECT contact_id, contact_code, company_name FROM contacts ORDER BY company_name ASC")->fetchAll();
    $salesList = $pdo->query("SELECT user_id, full_name FROM users WHERE account_status = 'Aktif' ORDER BY full_name ASC")->fetchAll();
} else {
    $stmtC = $pdo->prepare("SELECT contact_id, contact_code, company_name FROM contacts WHERE assigned_sales_id = ? ORDER BY company_name ASC");
    $stmtC->execute([$uid]);
    $contacts = $stmtC->fetchAll();
    $salesList = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contactId  = (int)($_POST['contact_id'] ?? 0);
    $leadTitle  = trim($_POST['lead_title'] ?? '');
    $category   = trim($_POST['product_category'] ?? '');
    $estQty     = (int)($_POST['estimated_qty'] ?? 0);
    $estVal     = (float)($_POST['estimated_value'] ?? 0);
    $priority   = $_POST['priority'] ?? 'Medium';
    $status     = $_POST['pipeline_status'] ?? 'New';
    $source     = trim($_POST['lead_source'] ?? '');
    $closeDate  = $_POST['expected_close_date'] ?: null;
    $lostReason = ($status === 'Lost') ? trim($_POST['lost_reason'] ?? '') : null;
    $notes      = trim($_POST['notes'] ?? '');
    $salesId    = is_admin() ? (int)($_POST['assigned_sales_id'] ?: $uid) : $uid;

    // Isi closed_at otomatis jika Won atau Lost
    $closedAt = in_array($status, ['Won', 'Lost'], true)
        ? ($ld['closed_at'] ?? date('Y-m-d H:i:s'))
        : null;

    if ($id > 0) {
        $stmt = $pdo->prepare("
            UPDATE leads
            SET contact_id = ?, lead_title = ?, product_category = ?, estimated_qty = ?,
                estimated_value = ?, priority = ?, pipeline_status = ?, lead_source = ?,
                expected_close_date = ?, lost_reason = ?, closed_at = ?, notes = ?, assigned_sales_id = ?
            WHERE lead_id = ?
        ");
        $stmt->execute([
            $contactId, $leadTitle, $category, $estQty, $estVal, $priority,
            $status, $source, $closeDate, $lostReason, $closedAt, $notes, $salesId, $id
        ]);
    } else {
        $code = generate_code($pdo, 'leads', 'lead_code', 'LEAD');
        $stmt = $pdo->prepare("
            INSERT INTO leads
            (lead_code, contact_id, lead_title, product_category, estimated_qty, estimated_value,
             priority, pipeline_status, lead_source, expected_close_date, lost_reason, closed_at, notes, assigned_sales_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $code, $contactId, $leadTitle, $category, $estQty, $estVal,
            $priority, $status, $source, $closeDate, $lostReason, $closedAt, $notes, $salesId
        ]);
    }

    // Jika status Won, otomatis ubah lifecycle contact menjadi Customer
    if ($status === 'Won' && $contactId > 0) {
        $pdo->prepare("UPDATE contacts SET lifecycle_status = 'Customer' WHERE contact_id = ?")->execute([$contactId]);
    }

    header('Location: leads.php');
    exit;
}

require 'header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h3>🎯 <?= e($title) ?></h3>
        <a href="leads.php" class="link-more">← Kembali ke Daftar</a>
    </div>

    <?php if (!$contacts): ?>
        <div class="alert-danger-box">
            Belum ada data perusahaan (Contact). <a href="contact_form.php"><b>Tambah Contact terlebih dahulu</b></a>.
        </div>
    <?php else: ?>
        <form method="post">
            <?php if ($ld): ?>
                <div class="field">
                    <label>Kode Lead</label>
                    <input value="<?= e($ld['lead_code']) ?>" disabled class="input-readonly">
                </div>
            <?php endif; ?>

            <div class="field">
                <label>Perusahaan / Contact *</label>
                <select name="contact_id" required>
                    <option value="">-- Pilih Perusahaan --</option>
                    <?php foreach ($contacts as $ct): ?>
                        <option value="<?= $ct['contact_id'] ?>" <?= ((int)($ld['contact_id'] ?? 0) === (int)$ct['contact_id']) ? 'selected' : '' ?>>
                            [<?= e($ct['contact_code']) ?>] <?= e($ct['company_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Judul Kebutuhan / Peluang *</label>
                <input name="lead_title" value="<?= e($ld['lead_title'] ?? '') ?>" placeholder="Contoh: Pengadaan Corrugated Box Ukuran 40x30x25 cm" required>
            </div>

            <div class="grid-2 mb-0">
                <div class="field">
                    <label>Kategori Produk Kemasan</label>
                    <select name="product_category">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach (['Corrugated Box', 'Folding Carton / Duplex', 'Flexible Packaging', 'Paper Bag & Kraft', 'Label & Sticker', 'Custom Packaging'] as $cat): ?>
                            <option value="<?= $cat ?>" <?= (($ld['product_category'] ?? '') === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Estimasi Kuantitas (Pcs)</label>
                    <input type="number" name="estimated_qty" min="0" value="<?= e($ld['estimated_qty'] ?? 0) ?>">
                </div>
            </div>

            <div class="grid-2 mb-0">
                <div class="field">
                    <label>Estimasi Nilai Deal (Rp) *</label>
                    <input type="number" name="estimated_value" min="0" step="1000" value="<?= e($ld['estimated_value'] ?? 0) ?>" required>
                </div>

                <div class="field">
                    <label>Prioritas (Priority) *</label>
                    <select name="priority">
                        <?php foreach (['Low', 'Medium', 'High'] as $pr): ?>
                            <option value="<?= $pr ?>" <?= (($ld['priority'] ?? 'Medium') === $pr) ? 'selected' : '' ?>><?= $pr ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid-2 mb-0">
                <div class="field">
                    <label>Status Pipeline *</label>
                    <select name="pipeline_status" id="pipelineStatusSelect">
                        <?php foreach (['New', 'Contacted', 'Qualified', 'Won', 'Lost'] as $st): ?>
                            <option value="<?= $st ?>" <?= (($ld['pipeline_status'] ?? 'New') === $st) ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Target Closing Date</label>
                    <input type="date" name="expected_close_date" value="<?= e($ld['expected_close_date'] ?? '') ?>">
                </div>
            </div>

            <div class="field" id="lostReasonWrap" style="display: <?= (($ld['pipeline_status'] ?? '') === 'Lost') ? 'block' : 'none' ?>;">
                <label>Alasan Lost (Lost Reason)</label>
                <input name="lost_reason" value="<?= e($ld['lost_reason'] ?? '') ?>" placeholder="Contoh: Harga kompetitor lebih rendah / Proyek ditunda klien">
            </div>

            <div class="field">
                <label>Sumber Lead (Lead Source)</label>
                <select name="lead_source">
                    <option value="">-- Pilih Sumber --</option>
                    <?php foreach (['Website / WhatsApp', 'Referensi Klien', 'Pameran / Event', 'Canvassing / Cold Call', 'Repeat Order'] as $src): ?>
                        <option value="<?= $src ?>" <?= (($ld['lead_source'] ?? '') === $src) ? 'selected' : '' ?>><?= $src ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if (is_admin()): ?>
                <div class="field">
                    <label>PIC Sales Penanggung Jawab</label>
                    <select name="assigned_sales_id">
                        <?php foreach ($salesList as $s): ?>
                            <option value="<?= $s['user_id'] ?>" <?= ((int)($ld['assigned_sales_id'] ?? $uid) === (int)$s['user_id']) ? 'selected' : '' ?>>
                                <?= e($s['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="field">
                <label>Spesifikasi & Catatan (Requirement)</label>
                <textarea name="notes" rows="3" placeholder="Ukuran dimensi, ketebalan bahan (single/double wall), finishing, dll."><?= e($ld['notes'] ?? '') ?></textarea>
            </div>

            <button class="btn">Simpan Lead</button>
            <a href="leads.php" class="btn btn-secondary">Batal</a>
        </form>
    <?php endif; ?>
</div>

<script>
const statusSel = document.getElementById('pipelineStatusSelect');
const lostWrap  = document.getElementById('lostReasonWrap');
if (statusSel && lostWrap) {
    statusSel.addEventListener('change', () => {
        lostWrap.style.display = statusSel.value === 'Lost' ? 'block' : 'none';
    });
}
</script>

<?php require 'footer.php'; ?>
