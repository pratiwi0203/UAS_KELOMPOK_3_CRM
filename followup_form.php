<?php
<<<<<<< HEAD
require 'config.php';
=======
require_once 'config.php';
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
login_required();
$title = 'Catat Follow-up Sales';

$uid = (int)$_SESSION['user']['id'];
$preLeadId = (int)($_GET['lead_id'] ?? 0);

if (is_admin()) {
<<<<<<< HEAD
    $leads =$pdo->query("
=======
    $leads = $pdo->query("
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        SELECT l.lead_id, l.lead_code, l.lead_title, c.company_name
        FROM leads l JOIN contacts c ON c.contact_id = l.contact_id
        ORDER BY l.created_at DESC
    ")->fetchAll();
} else {
<<<<<<< HEAD
    $stmtL =$pdo->prepare("
=======
    $stmtL = $pdo->prepare("
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        SELECT l.lead_id, l.lead_code, l.lead_title, c.company_name
        FROM leads l JOIN contacts c ON c.contact_id = l.contact_id
        WHERE l.assigned_sales_id = ?
        ORDER BY l.created_at DESC
    ");
    $stmtL->execute([$uid]);
<<<<<<< HEAD
    $leads =$stmtL->fetchAll();
=======
    $leads = $stmtL->fetchAll();
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leadId   = (int)$_POST['lead_id'];
<<<<<<< HEAD
    $channel  =$_POST['channel'] ?? 'Phone';
    $actDate  =$_POST['activity_datetime'] ?: date('Y-m-d H:i:s');
    $summary  = trim($_POST['activity_summary']);
    $result   = trim($_POST['followup_result']);
    $nextAct  = trim($_POST['next_action']);
    $nextDate =$_POST['next_followup_at'] ?: null;
    $newStat  =$_POST['update_status'] ?? '';

    $stmt =$pdo->prepare("
=======
    $channel  = $_POST['channel'] ?? 'Phone';
    $actDate  = $_POST['activity_datetime'] ?: date('Y-m-d H:i:s');
    $summary  = trim($_POST['activity_summary']);
    $result   = trim($_POST['followup_result']);
    $nextAct  = trim($_POST['next_action']);
    $nextDate = $_POST['next_followup_at'] ?: null;
    $newStat  = $_POST['update_status'] ?? '';

    $stmt = $pdo->prepare("
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        INSERT INTO followups
        (lead_id, activity_datetime, channel, activity_summary, followup_result, next_action, next_followup_at, created_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
<<<<<<< HEAD
    $stmt->execute([$leadId,$actDate, $channel,$summary, $result,$nextAct, $nextDate,$uid]);

    if ($newStat !== '' && $leadId > 0) {$pdo->prepare("UPDATE leads SET pipeline_status = ? WHERE lead_id = ?")->execute([$newStat,$leadId]);
        if ($newStat === 'Won') {
            $pdo->prepare(" UPDATE contacts c JOIN leads l ON l.contact_id = c.contact_id SET c.lifecycle_status = 'Customer' WHERE l.lead_id = ? ")->execute([$leadId]);
=======
    $stmt->execute([$leadId, $actDate, $channel, $summary, $result, $nextAct, $nextDate, $uid]);

    if ($newStat !== '' && $leadId > 0) {
        $closedAt = in_array($newStat, ['Won', 'Lost'], true) ? date('Y-m-d H:i:s') : null;
        $pdo->prepare("UPDATE leads SET pipeline_status = ?, closed_at = COALESCE(closed_at, ?) WHERE lead_id = ?")->execute([$newStat, $closedAt, $leadId]);
        if ($newStat === 'Won') {
            $pdo->prepare("UPDATE contacts c JOIN leads l ON l.contact_id = c.contact_id SET c.lifecycle_status = 'Customer' WHERE l.lead_id = ?")->execute([$leadId]);
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        }
    }

    header('Location: followups.php');
    exit;
}

require 'header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h3>📅 Catat Aktivitas Follow-up</h3>
        <a href="followups.php" class="link-more">← Kembali</a>
    </div>

    <?php if (!$leads): ?>
<<<<<<< HEAD
        <div style="padding:16px;background:#fef2f2;color:#b91c1c;border-radius:10px;margin-bottom:16px">
=======
        <div class="alert-danger-box">
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
            Buat lead terlebih dahulu. <a href="lead_form.php"><b>Tambah lead</b></a>
        </div>
    <?php else: ?>
        <form method="post">
            <div class="field">
                <label>Pilih Lead / Peluang *</label>
                <select name="lead_id" required>
                    <option value="">-- Pilih Lead --</option>
<<<<<<< HEAD
                    <?php foreach ($leads as$ld): ?>
=======
                    <?php foreach ($leads as $ld): ?>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
                        <option value="<?= $ld['lead_id'] ?>" <?= $preLeadId === (int)$ld['lead_id'] ? 'selected' : '' ?>>
                            [<?= e($ld['lead_code']) ?>] <?= e($ld['company_name']) ?> — <?= e($ld['lead_title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Channel Komunikasi *</label>
                <select name="channel">
                    <?php foreach (['Phone', 'WhatsApp', 'Email', 'Meeting'] as $ch): ?>
                        <option value="<?= $ch ?>"><?= $ch ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Tanggal & Waktu Follow-up *</label>
                <input type="datetime-local" name="activity_datetime" value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>

            <div class="field">
                <label>Ringkasan Aktivitas *</label>
                <textarea name="activity_summary" rows="3" placeholder="Contoh: Sudah kirim penawaran harga corrugated box dan sampel bahan ke PIC." required></textarea>
            </div>

            <div class="field">
                <label>Hasil Follow-up</label>
                <input name="followup_result" placeholder="Contoh: PIC tertarik, menunggu persetujuan manajer">
            </div>

            <div class="field">
                <label>Tindak Lanjut Berikutnya (Next Action)</label>
                <input name="next_action" placeholder="Contoh: Konfirmasi persetujuan desain & PO">
            </div>

            <div class="field">
                <label>Jadwal Follow-up Berikutnya (Akan Muncul di Notifikasi)</label>
                <input type="datetime-local" name="next_followup_at" value="<?= date('Y-m-d\T09:00', strtotime('+1 day')) ?>">
            </div>

            <div class="field">
                <label>Perbarui Status Pipeline Lead (Opsional)</label>
                <select name="update_status">
                    <option value="">-- Tetap seperti sebelumnya --</option>
                    <?php foreach (['Contacted', 'Qualified', 'Won', 'Lost'] as $st): ?>
                        <option value="<?= $st ?>"><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn">Simpan Follow-up</button>
<<<<<<< HEAD
            <a href="followups.php" class="btn" style="background:#64748b">Batal</a>
=======
            <a href="followups.php" class="btn btn-secondary">Batal</a>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        </form>
    <?php endif; ?>
</div>

<<<<<<< HEAD
<?php require 'footer.php'; ?>
=======
<?php require 'footer.php'; ?>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
