<?php
require 'config.php';
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$from = $_GET['from'] ?? date('Y-01-01');
$to   = $_GET['to']   ?? date('Y-12-31');

// 1. Export ke CSV (Bisa langsung dibuka di Excel)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="Laporan_CRM_WJL_' . $from . '_sd_' . $to . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Kode Lead', 'Perusahaan / Pelanggan', 'Judul / Kebutuhan', 'Status Pipeline', 'Nilai Estimasi (Rp)', 'Sales PIC', 'Tanggal Dibuat']);

    $stmtExp = $pdo->prepare("
        SELECT l.lead_code, COALESCE(c.company_name, '-'), l.lead_title, l.pipeline_status, l.estimated_value, COALESCE(u.full_name, '-'), l.created_at
        FROM leads l
        LEFT JOIN contacts c ON l.contact_id = c.contact_id
        LEFT JOIN users u ON l.assigned_sales_id = u.user_id
        WHERE DATE(l.created_at) BETWEEN ? AND ?
        ORDER BY l.created_at DESC
    ");
    $stmtExp->execute([$from, $to]);
    while ($row = $stmtExp->fetch(PDO::FETCH_NUM)) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

// 2. Ringkasan Statistik Periode
$stmtSummary = $pdo->prepare("
    SELECT 
        COUNT(*) AS total_leads,
        SUM(CASE WHEN pipeline_status IN ('Won', 'Closed Won') THEN 1 ELSE 0 END) AS total_won,
        SUM(CASE WHEN pipeline_status IN ('Lost', 'Closed Lost') THEN 1 ELSE 0 END) AS total_lost,
        COALESCE(SUM(CASE WHEN pipeline_status IN ('Won', 'Closed Won') THEN estimated_value ELSE 0 END), 0) AS revenue_won,
        COALESCE(SUM(CASE WHEN pipeline_status NOT IN ('Won', 'Closed Won', 'Lost', 'Closed Lost') THEN estimated_value ELSE 0 END), 0) AS pipeline_active
    FROM leads
    WHERE DATE(created_at) BETWEEN ? AND ?
");
$stmtSummary->execute([$from, $to]);
$sum = $stmtSummary->fetch();

$winRate = ($sum['total_leads'] > 0) ? round(($sum['total_won'] / $sum['total_leads']) * 100, 1) : 0;

// 3. Rekap Performa Per Sales
$stmtSales = $pdo->prepare("
    SELECT 
        u.full_name,
        COUNT(l.lead_id) AS jml_lead,
        SUM(CASE WHEN l.pipeline_status IN ('Won', 'Closed Won') THEN 1 ELSE 0 END) AS jml_won,
        COALESCE(SUM(CASE WHEN l.pipeline_status IN ('Won', 'Closed Won') THEN l.estimated_value ELSE 0 END), 0) AS total_omzet
    FROM users u
    LEFT JOIN leads l ON l.assigned_sales_id = u.user_id AND DATE(l.created_at) BETWEEN ? AND ?
    WHERE u.role IN ('Sales', 'Admin')
    GROUP BY u.user_id, u.full_name
    ORDER BY total_omzet DESC
");
$stmtSales->execute([$from, $to]);
$salesPerf = $stmtSales->fetchAll();

// 4. Rincian Transaksi & Leads
$stmtList = $pdo->prepare("
    SELECT l.*, c.company_name, u.full_name AS sales_name
    FROM leads l
    LEFT JOIN contacts c ON l.contact_id = c.contact_id
    LEFT JOIN users u ON l.assigned_sales_id = u.user_id
    WHERE DATE(l.created_at) BETWEEN ? AND ?
    ORDER BY l.created_at DESC
");
$stmtList->execute([$from, $to]);
$leads = $stmtList->fetchAll();

$title = 'Laporan Penjualan & CRM';
require 'header.php';
?>

<style>
@media print {
    .side, .top, .no-print { display: none !important; }
    .main { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>

<div class="card no-print" style="margin-bottom:18px;display:flex;flex-wrap:wrap;gap:12px;align-items:end;justify-content:space-between">
    <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:end">
        <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px">Dari Tanggal</label>
            <input type="date" name="from" value="<?= e($from) ?>" style="padding:7px 10px;border-radius:8px;border:1px solid #cbd5e1">
        </div>
        <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px">Sampai Tanggal</label>
            <input type="date" name="to" value="<?= e($to) ?>" style="padding:7px 10px;border-radius:8px;border:1px solid #cbd5e1">
        </div>
        <button class="btn" type="submit">🔍 Tampilkan</button>
    </form>

    <div style="display:flex;gap:8px">
        <a href="reports.php?from=<?= e($from) ?>&to=<?= e($to) ?>&export=csv" class="btn" style="background:#15803d">📥 Export CSV (Excel)</a>
        <button type="button" onclick="window.print()" class="btn" style="background:#1e3a8a">🖨️ Cetak / PDF</button>
    </div>
</div>

<!-- Kartu Ringkasan -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:20px">
    <div class="card">
        <div style="font-size:12px;color:#64748b;font-weight:700">TOTAL LEADS PERIODE INI</div>
        <div style="font-size:24px;font-weight:800;margin-top:6px"><?= number_format($sum['total_leads']) ?></div>
    </div>
    <div class="card">
        <div style="font-size:12px;color:#64748b;font-weight:700">DEAL WON</div>
        <div style="font-size:24px;font-weight:800;color:#15803d;margin-top:6px"><?= number_format($sum['total_won']) ?> <small style="font-size:13px">(<?= $winRate ?>%)</small></div>
    </div>
    <div class="card">
        <div style="font-size:12px;color:#64748b;font-weight:700">OMZET WON</div>
        <div style="font-size:22px;font-weight:800;color:#15803d;margin-top:6px">Rp <?= number_format($sum['revenue_won'], 0, ',', '.') ?></div>
    </div>
    <div class="card">
        <div style="font-size:12px;color:#64748b;font-weight:700">POTENSI PIPELINE AKTIF</div>
        <div style="font-size:22px;font-weight:800;color:#1d4ed8;margin-top:6px">Rp <?= number_format($sum['pipeline_active'], 0, ',', '.') ?></div>
    </div>
</div>

<!-- Performa Per Sales -->
<div class="card" style="margin-bottom:20px">
    <h3 style="margin-top:0">🏆 Rekap Performa Tim Sales (<?= e($from) ?> s/d <?= e($to) ?>)</h3>
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Nama Sales / PIC</th>
                    <th>Total Leads</th>
                    <th>Deal Won</th>
                    <th>Total Omzet (Won)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salesPerf as $sp): ?>
                <tr>
                    <td><strong><?= e($sp['full_name']) ?></strong></td>
                    <td><?= (int)$sp['jml_lead'] ?></td>
                    <td><?= (int)$sp['jml_won'] ?></td>
                    <td><strong>Rp <?= number_format($sp['total_omzet'], 0, ',', '.') ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Rincian Data Leads & Penjualan -->
<div class="card">
    <h3 style="margin-top:0">📋 Rincian Transaksi & Leads</h3>
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Perusahaan</th>
                    <th>Judul / Kebutuhan</th>
                    <th>Status</th>
                    <th>Estimasi Nilai</th>
                    <th>Sales PIC</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$leads): ?>
                    <tr><td colspan="7" style="text-align:center;color:#94a3b8">Belum ada data pada rentang tanggal ini.</td></tr>
                <?php else: foreach ($leads as $l): ?>
                <tr>
                    <td><?= e($l['lead_code'] ?? '-') ?></td>
                    <td><strong><?= e($l['company_name'] ?? '-') ?></strong></td>
                    <td><?= e($l['lead_title'] ?? '-') ?></td>
                    <td><span class="badge"><?= e($l['pipeline_status']) ?></span></td>
                    <td>Rp <?= number_format((float)$l['estimated_value'], 0, ',', '.') ?></td>
                    <td><?= e($l['sales_name'] ?? '-') ?></td>
                    <td><?= date('d M Y', strtotime($l['created_at'])) ?></td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>