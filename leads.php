<?php
require_once 'config.php';
login_required();
$title = 'Data Leads & Pipeline';

$uid = (int)$_SESSION['user']['id'];
$search = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$sql = "
    SELECT l.*, c.company_name, c.contact_person, u.full_name AS sales_name
    FROM leads l
    JOIN contacts c ON c.contact_id = l.contact_id
    LEFT JOIN users u ON u.user_id = l.assigned_sales_id
    WHERE 1=1
";
$params = [];

if (!is_admin()) {
    $sql .= " AND l.assigned_sales_id = ?";
    $params[] = $uid;
}
if ($search !== '') {
    $sql .= " AND (l.lead_code LIKE ? OR l.lead_title LIKE ? OR c.company_name LIKE ? OR l.product_category LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like, $like);
}
if ($statusFilter !== '') {
    $sql .= " AND l.pipeline_status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY l.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require 'header.php';
?>

<div class="page-head">
    <div>
        <h1>🎯 Data Leads & Pipeline</h1>
        <p>Daftar peluang penjualan kemasan dan status penawaran WAJATRI</p>
    </div>
    <a href="lead_form.php" class="btn">+ Tambah Lead</a>
</div>

<div class="panel">
    <form method="get" class="bar filter-bar">
        <div class="filter-group">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari kode, judul lead, perusahaan, produk..." class="filter-input">
            <select name="status" class="filter-select">
                <option value="">Semua Status Pipeline</option>
                <?php foreach (['New', 'Contacted', 'Qualified', 'Won', 'Lost'] as $st): ?>
                    <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn" type="submit">Filter</button>
            <?php if ($search !== '' || $statusFilter !== ''): ?>
                <a href="leads.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="tablewrap">
        <table>
            <tr>
                <th>Kode</th>
                <th>Perusahaan & Peluang</th>
                <th>Kategori & Est. Qty</th>
                <th>Estimasi Nilai</th>
                <th>Status</th>
                <th>Target Close</th>
                <th>PIC Sales</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><b><?= e($r['lead_code']) ?></b></td>
                    <td>
                        <b><?= e($r['company_name']) ?></b><br>
                        <small class="text-sub-sm"><?= e($r['lead_title']) ?></small>
                    </td>
                    <td>
                        <?= e($r['product_category'] ?: '-') ?><br>
                        <small class="text-muted-sm"><?= number_format((int)$r['estimated_qty'], 0, ',', '.') ?> pcs</small>
                    </td>
                    <td><b>Rp <?= number_format((float)$r['estimated_value'], 0, ',', '.') ?></b></td>
                    <td><span class="badge <?= e($r['pipeline_status']) ?>"><?= e($r['pipeline_status']) ?></span></td>
                    <td><?= $r['expected_close_date'] ? date('d M Y', strtotime($r['expected_close_date'])) : '-' ?></td>
                    <td><?= e($r['sales_name'] ?? '-') ?></td>
                    <td>
                        <a href="followup_form.php?lead_id=<?= $r['lead_id'] ?>">Follow-up</a> |
                        <a href="lead_form.php?id=<?= $r['lead_id'] ?>">Edit</a> |
                        <a href="lead_delete.php?id=<?= $r['lead_id'] ?>" onclick="return confirm('Hapus data lead ini beserta riwayat follow-up-nya?')" class="text-danger">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="8" class="empty">Belum ada data lead. Klik <b>+ Tambah Lead</b> untuk menambahkan peluang penjualan.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>