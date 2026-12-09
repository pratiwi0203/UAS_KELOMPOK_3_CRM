<?php
require_once 'config.php';
login_required();
$title = 'Laporan Penjualan & Aktivitas';

$uid = (int)$_SESSION['user']['id'];
$whereL = is_admin() ? "1=1" : "l.assigned_sales_id = $uid";

$startDate = $_GET['start'] ?? date('Y-m-01');
$endDate   = $_GET['end']   ?? date('Y-m-t');

$dateFilterL = "DATE(l.created_at) BETWEEN '$startDate' AND '$endDate'";

// Ringkasan KPI Laporan
$totalLeads = (int)$pdo->query("SELECT COUNT(*) FROM leads l WHERE $whereL AND $dateFilterL")->fetchColumn();
$wonLeads   = (int)$pdo->query("SELECT COUNT(*) FROM leads l WHERE l.pipeline_status = 'Won' AND $whereL AND $dateFilterL")->fetchColumn();
$lostLeads  = (int)$pdo->query("SELECT COUNT(*) FROM leads l WHERE l.pipeline_status = 'Lost' AND $whereL AND $dateFilterL")->fetchColumn();
$totalRev   = (float)$pdo->query("SELECT COALESCE(SUM(l.estimated_value), 0) FROM leads l WHERE l.pipeline_status = 'Won' AND $whereL AND $dateFilterL")->fetchColumn();
$pipeValue  = (float)$pdo->query("SELECT COALESCE(SUM(l.estimated_value), 0) FROM leads l WHERE l.pipeline_status NOT IN ('Won', 'Lost') AND $whereL AND $dateFilterL")->fetchColumn();
$winRate    = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 1) : 0;

// Laporan per Status Pipeline
$byPipeline = $pdo->query("
    SELECT l.pipeline_status AS status_name,
           COUNT(*) AS jumlah_lead,
           COALESCE(SUM(l.estimated_value), 0) AS total_nilai
    FROM leads l
    WHERE $whereL AND $dateFilterL
    GROUP BY l.pipeline_status
    ORDER BY FIELD(l.pipeline_status, 'New', 'Contacted', 'Qualified', 'Won', 'Lost')
")->fetchAll();

// Laporan Performa per Sales
$bySales = $pdo->query("
    SELECT u.full_name, u.role,
           COUNT(DISTINCT l.lead_id) AS total_lead,
           SUM(CASE WHEN l.pipeline_status = 'Won' THEN 1 ELSE 0 END) AS total_won,
           COALESCE(SUM(CASE WHEN l.pipeline_status = 'Won' THEN l.estimated_value ELSE 0 END), 0) AS total_revenue,
           (SELECT COUNT(*) FROM followups f JOIN leads l2 ON l2.lead_id = f.lead_id WHERE l2.assigned_sales_id = u.user_id AND DATE(f.activity_datetime) BETWEEN '$startDate' AND '$endDate') AS total_fu
    FROM users u
    LEFT JOIN leads l ON l.assigned_sales_id = u.user_id AND $dateFilterL
    WHERE u.account_status = 'Aktif' " . (is_admin() ? "" : "AND u.user_id = $uid") . "
    GROUP BY u.user_id
    ORDER BY total_revenue DESC, total_lead DESC
")->fetchAll();

require 'header.php';
?>

<div class="page-head">
    <div>
        <h1>📊 Laporan Penjualan & Aktivitas</h1>
        <p>Rekapitulasi pipeline, konversi deal, dan omzet periode <?= date('d M Y', strtotime($startDate)) ?> – <?= date('d M Y', strtotime($endDate)) ?></p>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-secondary">🖨️ Cetak Laporan</button>
</div>

<div class="panel">
    <form method="get" class="bar filter-bar mb-0">
        <div class="filter-group">
            <input type="date" name="start" value="<?= e($startDate) ?>" class="filter-select" required>
            <input type="date" name="end" value="<?= e($endDate) ?>" class="filter-select" required>
            <button type="submit" class="btn">Tampilkan Periode</button>
            <a href="reports.php" class="btn btn-secondary">Bulan Ini</a>
        </div>
    </form>
</div>

<div class="stat-grid">
    <div class="stat-card stat-blue">
        <div class="stat-icon">🎯</div>
        <div class="stat-info">
            <small>Total Peluang (Leads)</small>
            <strong><?= $totalLeads ?></strong>
            <span>Win Rate: <?= $winRate ?>%</span>
        </div>
    </div>
    <div class="stat-card stat-teal">
        <div class="stat-icon">🏆</div>
        <div class="stat-info">
            <small>Deal Berhasil (Won)</small>
            <strong><?= $wonLeads ?></strong>
            <span>Lost: <?= $lostLeads ?> deal</span>
        </div>
    </div>
    <div class="stat-card stat-amber">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <small>Potensi Pipeline Aktif</small>
            <strong class="stat-rev-amount">Rp <?= number_format($pipeValue, 0, ',', '.') ?></strong>
            <span>Dalam proses negosiasi</span>
        </div>
    </div>
    <div class="stat-card stat-emerald">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
            <small>Total Omzet Won</small>
            <strong class="stat-rev-amount">Rp <?= number_format($totalRev, 0, ',', '.') ?></strong>
            <span>Periode terpilih</span>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="panel mb-0">
        <div class="panel-head">
            <h3>⏳ Rekapitulasi per Tahap Pipeline</h3>
        </div>
        <div class="tablewrap">
            <table>
                <tr>
                    <th>Status Pipeline</th>
                    <th>Jumlah Lead</th>
                    <th>Total Nilai</th>
                </tr>
                <?php foreach ($byPipeline as $bp): ?>
                    <tr>
                        <td><span class="badge <?= e($bp['status_name']) ?>"><?= e($bp['status_name']) ?></span></td>
                        <td><b><?= (int)$bp['jumlah_lead'] ?></b> Leads</td>
                        <td><b>Rp <?= number_format((float)$bp['total_nilai'], 0, ',', '.') ?></b></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$byPipeline): ?>
                    <tr><td colspan="3" class="empty">Tidak ada data pada rentang tanggal ini.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="panel mb-0">
        <div class="panel-head">
            <h3>👥 Rekap Performa Tim Sales</h3>
        </div>
        <div class="tablewrap">
            <table>
                <tr>
                    <th>Nama Sales</th>
                    <th>Follow-up</th>
                    <th>Leads</th>
                    <th>Won</th>
                    <th>Omzet</th>
                </tr>
                <?php foreach ($bySales as $bs): ?>
                    <tr>
                        <td><b><?= e($bs['full_name']) ?></b></td>
                        <td><?= (int)$bs['total_fu'] ?>x</td>
                        <td><?= (int)$bs['total_lead'] ?></td>
                        <td><span class="badge Won"><?= (int)$bs['total_won'] ?></span></td>
                        <td><b>Rp <?= number_format((float)$bs['total_revenue'], 0, ',', '.') ?></b></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$bySales): ?>
                    <tr><td colspan="5" class="empty">Belum ada data aktivitas tim.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>