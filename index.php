<?php
<<<<<<< HEAD
require 'config.php';
=======
require_once 'config.php';
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
login_required();
$title = is_admin() ? t('dash_admin') : t('dash_sales');

$uid = (int)$_SESSION['user']['id'];
$whereC = is_admin() ? "1=1" : "assigned_sales_id = $uid";
$whereL = is_admin() ? "1=1" : "l.assigned_sales_id = $uid";
$whereF = is_admin() ? "1=1" : "l.assigned_sales_id = $uid";

// Filter Kalender Periode Interaktif
$period = $_GET['period'] ?? 'this_month';
<<<<<<< HEAD
$startDate = $_GET['start'] ?? date('Y-m-01');
$endDate   = $_GET['end']   ?? date('Y-m-t');
=======
$rawStart = $_GET['start'] ?? '';
$rawEnd   = $_GET['end']   ?? '';
$startDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawStart) ? $rawStart : date('Y-m-01');
$endDate   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawEnd)   ? $rawEnd   : date('Y-m-t');
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb

switch ($period) {
    case 'last_month':
        $startDate = date('Y-m-01', strtotime('first day of last month'));
        $endDate   = date('Y-m-t', strtotime('last day of last month'));
        $periodLabel = date('j', strtotime($startDate)) . ' – ' . date('j F Y', strtotime($endDate));
        break;
    case 'last_30':
        $startDate = date('Y-m-d', strtotime('-30 days'));
        $endDate   = date('Y-m-d');
        $periodLabel = date('d M', strtotime($startDate)) . ' – ' . date('d M Y', strtotime($endDate));
        break;
    case 'this_year':
        $startDate = date('Y-01-01');
        $endDate   = date('Y-12-31');
        $periodLabel = '1 Jan – 31 Dec ' . date('Y');
        break;
    case 'custom':
        $periodLabel = date('d M Y', strtotime($startDate)) . ' – ' . date('d M Y', strtotime($endDate));
        break;
    case 'all':
        $startDate = '2000-01-01';
        $endDate   = '2099-12-31';
        $periodLabel = t('all_time');
        break;
    default:
        $period = 'this_month';
        $startDate = date('Y-m-01');
        $endDate   = date('Y-m-t');
        $periodLabel = '1 – ' . date('t F Y');
        break;
}

$dateFilterC = "DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
$dateFilterL = "DATE(l.created_at) BETWEEN '$startDate' AND '$endDate'";
$dateFilterF = "DATE(f.activity_datetime) BETWEEN '$startDate' AND '$endDate'";

// 5 Kartu Statistik Utama
$totalContacts = (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE $whereC AND $dateFilterC")->fetchColumn();
$totalLeads    = (int)$pdo->query("SELECT COUNT(*) FROM leads l WHERE $whereL AND $dateFilterL")->fetchColumn();
$todayFollowup = (int)$pdo->query("SELECT COUNT(*) FROM followups f JOIN leads l ON l.lead_id = f.lead_id WHERE DATE(f.activity_datetime) = CURDATE() AND $whereF")->fetchColumn();
$leadsWon      = (int)$pdo->query("SELECT COUNT(*) FROM leads l WHERE l.pipeline_status = 'Won' AND $whereL AND $dateFilterL")->fetchColumn();
$salesRevenue  = (float)$pdo->query("SELECT COALESCE(SUM(l.estimated_value), 0) FROM leads l WHERE l.pipeline_status = 'Won' AND $whereL AND $dateFilterL")->fetchColumn();

$revenueTarget = 100000000;
$revPercent    = min(100, round(($salesRevenue / max(1, $revenueTarget)) * 100, 1));

// Sales Pipeline (1 - 5)
$stages = $pdo->query("SELECT l.pipeline_status, COUNT(*) n FROM leads l WHERE $whereL AND $dateFilterL GROUP BY l.pipeline_status")->fetchAll(PDO::FETCH_KEY_PAIR);

// Follow-up Terbaru
$recentFollowups = $pdo->query("
    SELECT f.activity_datetime, c.company_name, c.contact_person, u.full_name AS sales_name, l.pipeline_status
    FROM followups f
    JOIN leads l ON l.lead_id = f.lead_id
    JOIN contacts c ON c.contact_id = l.contact_id
    LEFT JOIN users u ON u.user_id = COALESCE(f.created_by, l.assigned_sales_id)
    WHERE $whereF AND $dateFilterF
    ORDER BY f.activity_datetime DESC
    LIMIT 4
")->fetchAll();

// Sales Revenue per Sales
$salesStats = $pdo->query("
    SELECT u.full_name, u.avatar,
           COUNT(CASE WHEN $dateFilterL THEN l.lead_id END) AS total_leads,
           COALESCE(SUM(CASE WHEN l.pipeline_status = 'Won' AND $dateFilterL THEN l.estimated_value ELSE 0 END), 0) AS total_omzet
    FROM users u
    LEFT JOIN leads l ON l.assigned_sales_id = u.user_id
    WHERE u.role = 'Sales' AND u.account_status = 'Aktif'
    GROUP BY u.user_id
    ORDER BY total_omzet DESC, total_leads DESC
    LIMIT 4
")->fetchAll();

// Grafik Aktivitas Follow-up Minggu Ini
$daysLabel = ($LANG === 'en') ? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'] : ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
$dayCounts = [0, 0, 0, 0, 0];
$rawChart = $pdo->query("
    SELECT WEEKDAY(f.activity_datetime) AS wd, COUNT(*) AS cnt
    FROM followups f
    JOIN leads l ON l.lead_id = f.lead_id
    WHERE YEARWEEK(f.activity_datetime, 1) = YEARWEEK(CURDATE(), 1) AND $whereF
    GROUP BY wd
")->fetchAll(PDO::FETCH_KEY_PAIR);

for ($i = 0; $i < 5; $i++) {
    $dayCounts[$i] = (int)($rawChart[$i] ?? 0);
}
$maxVal = max(10, max($dayCounts));

require 'header.php';
?>

<<<<<<< HEAD
<style>
.cal-menu { width: 290px; padding: 12px; }
.cal-opt {
    display: flex; justify-content: space-between; align-items: center;
    padding: 8px 11px; border-radius: 8px; text-decoration: none;
    color: var(--text-sub); font-size: 13px; font-weight: 600; margin-bottom: 3px;
}
.cal-opt:hover, .cal-opt.active { background: var(--blue-50); color: var(--blue-600); }
.rev-bar-bg { width: 100%; height: 7px; background: var(--border-color); border-radius: 99px; margin-top: 6px; overflow: hidden; }
.rev-bar-fill { height: 100%; background: var(--emerald-600); border-radius: 99px; transition: width 0.4s ease; }
</style>

=======
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
<div class="page-head">
    <div>
        <h1>▦ <?= e($title) ?></h1>
        <p><?= e(t('dash_sub')) ?></p>
    </div>

    <div class="dropdown-wrap" id="periodWrap">
        <button type="button" class="period-badge" onclick="document.getElementById('periodMenu').classList.toggle('show')">
            📅 <?= e(t('period')) ?>: <?= e($periodLabel) ?> ▾
        </button>

        <div class="dropdown-menu cal-menu" id="periodMenu">
            <a href="?period=this_month" class="cal-opt <?= $period === 'this_month' ? 'active' : '' ?>">
                <span><?= e(t('this_month')) ?></span><span><?= $period === 'this_month' ? '✓' : '' ?></span>
            </a>
            <a href="?period=last_month" class="cal-opt <?= $period === 'last_month' ? 'active' : '' ?>">
                <span><?= e(t('last_month')) ?></span><span><?= $period === 'last_month' ? '✓' : '' ?></span>
            </a>
            <a href="?period=last_30" class="cal-opt <?= $period === 'last_30' ? 'active' : '' ?>">
                <span><?= e(t('last_30')) ?></span><span><?= $period === 'last_30' ? '✓' : '' ?></span>
            </a>
            <a href="?period=this_year" class="cal-opt <?= $period === 'this_year' ? 'active' : '' ?>">
                <span><?= e(t('this_year')) ?></span><span><?= $period === 'this_year' ? '✓' : '' ?></span>
            </a>
            <a href="?period=all" class="cal-opt <?= $period === 'all' ? 'active' : '' ?>">
                <span><?= e(t('all_time')) ?></span><span><?= $period === 'all' ? '✓' : '' ?></span>
            </a>

<<<<<<< HEAD
            <hr style="border:0;border-top:1px solid var(--border-soft);margin:8px 0">
            <form method="get" style="font-size:12px">
                <input type="hidden" name="period" value="custom">
                <div style="font-weight:700;color:var(--text-main);margin-bottom:6px"><?= e(t('custom_range')) ?></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:8px">
                    <input type="date" name="start" value="<?= e($startDate) ?>" style="padding:6px;border:1px solid var(--border-color);border-radius:7px;background:var(--surface);color:var(--text-main);font-size:11px" required>
                    <input type="date" name="end" value="<?= e($endDate) ?>" style="padding:6px;border:1px solid var(--border-color);border-radius:7px;background:var(--surface);color:var(--text-main);font-size:11px" required>
                </div>
                <button type="submit" class="btn" style="width:100%;justify-content:center;padding:7px"><?= e(t('apply')) ?></button>
=======
            <hr class="cal-divider">
            <form method="get" class="cal-custom-form">
                <input type="hidden" name="period" value="custom">
                <div class="cal-custom-title"><?= e(t('custom_range')) ?></div>
                <div class="cal-custom-grid">
                    <input type="date" name="start" value="<?= e($startDate) ?>" class="cal-date-input" required>
                    <input type="date" name="end" value="<?= e($endDate) ?>" class="cal-date-input" required>
                </div>
                <button type="submit" class="btn btn-block"><?= e(t('apply')) ?></button>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
            </form>
        </div>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card stat-navy">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <small><?= e(t('total_contacts')) ?></small>
            <strong><?= $totalContacts ?></strong>
            <span>↑ <?= e(t('sub_contacts')) ?></span>
        </div>
    </div>
    <div class="stat-card stat-blue">
        <div class="stat-icon">🎯</div>
        <div class="stat-info">
            <small><?= e(t('total_leads')) ?></small>
            <strong><?= $totalLeads ?></strong>
            <span>↑ <?= e(t('sub_leads')) ?></span>
        </div>
    </div>
    <div class="stat-card stat-amber">
        <div class="stat-icon">📅</div>
        <div class="stat-info">
            <small><?= e(t('today_fu')) ?></small>
            <strong><?= $todayFollowup ?></strong>
            <span>↑ <?= e(t('sub_fu')) ?></span>
        </div>
    </div>
    <div class="stat-card stat-teal">
        <div class="stat-icon">🏆</div>
        <div class="stat-info">
            <small><?= e(t('leads_won')) ?></small>
            <strong><?= $leadsWon ?></strong>
            <span>↑ <?= e(t('sub_won')) ?></span>
        </div>
    </div>
    <div class="stat-card stat-emerald">
        <div class="stat-icon">💰</div>
<<<<<<< HEAD
        <div class="stat-info" style="width:100%">
            <small><?= e(t('sales_revenue')) ?></small>
            <strong style="font-size:18px;">Rp <?= number_format($salesRevenue, 0, ',', '.') ?></strong>
=======
        <div class="stat-info w-100">
            <small><?= e(t('sales_revenue')) ?></small>
            <strong class="stat-rev-amount">Rp <?= number_format($salesRevenue, 0, ',', '.') ?></strong>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
            <span><?= $revPercent ?>% dari target Rp 100 Jt</span>
            <div class="rev-bar-bg">
                <div class="rev-bar-fill" style="width:<?= $revPercent ?>%"></div>
            </div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>⏳ <?= e(t('pipeline')) ?></h3>
        <a href="leads.php" class="link-more"><?= e(t('see_detail')) ?></a>
    </div>
    <div class="pipeline-row">
        <?php
        $pipeMeta = [
            ['New', 'p-new', 1],
            ['Contacted', 'p-contacted', 2],
            ['Qualified', 'p-qualified', 3],
            ['Won', 'p-won', 4],
            ['Lost', 'p-lost', 5],
        ];
        foreach ($pipeMeta as $idx => [$label, $cls, $num]):
        ?>
            <div class="pipe-step <?= $cls ?>">
                <div class="pipe-num"><?= $num ?></div>
                <div>
<<<<<<< HEAD
                    <small style="font-size:12px;color:var(--text-muted);font-weight:600;display:block"><?= $label ?></small>
                    <strong style="font-size:20px;color:var(--text-main)"><?= $stages[$label] ?? 0 ?></strong>
=======
                    <small class="pipe-label"><?= $label ?></small>
                    <strong class="pipe-value"><?= $stages[$label] ?? 0 ?></strong>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
                </div>
            </div>
            <?php if ($idx < 4): ?><span class="pipe-arrow">›</span><?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid-2">
<<<<<<< HEAD
    <div class="panel" style="margin-bottom:0">
=======
    <div class="panel mb-0">
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        <div class="panel-head">
            <h3>📊 <?= e(t('fu_chart')) ?></h3>
            <a href="followups.php" class="link-more"><?= e(t('see_chart')) ?></a>
        </div>
        <?php
        $xs = [55, 130, 205, 280, 355];
        $pts = [];
        foreach ($dayCounts as $i => $val) {
            $y = 140 - (($val / $maxVal) * 110);
            $pts[] = [$xs[$i], round($y, 1), $val];
        }
        $polyPoints = implode(' ', array_map(fn($p) => "{$p[0]},{$p[1]}", $pts));
        $areaPoints = "55,140 $polyPoints 355,140";
        ?>
<<<<<<< HEAD
        <svg viewBox="0 0 400 170" style="width:100%;height:auto">
=======
        <svg viewBox="0 0 400 170" class="chart-svg">
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
            <defs>
                <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#2563eb" stop-opacity="0.28"/>
                    <stop offset="100%" stop-color="#2563eb" stop-opacity="0.02"/>
                </linearGradient>
            </defs>
            <?php for ($g = 0; $g <= 5; $g++): $gy = 140 - ($g * 22); ?>
                <line x1="40" y1="<?= $gy ?>" x2="375" y2="<?= $gy ?>" stroke="var(--border-color)" stroke-width="1"/>
                <text x="28" y="<?= $gy + 4 ?>" font-size="10" fill="var(--text-muted)" text-anchor="end"><?= round(($maxVal / 5) * $g) ?></text>
            <?php endfor; ?>
            <polygon points="<?= $areaPoints ?>" fill="url(#areaGrad)"/>
            <polyline fill="none" stroke="#2563eb" stroke-width="2.5" points="<?= $polyPoints ?>"/>
            <?php foreach ($pts as $i => [$px, $py, $val]): ?>
                <circle cx="<?= $px ?>" cy="<?= $py ?>" r="4" fill="#2563eb"/>
                <text x="<?= $px ?>" y="<?= $py - 8 ?>" font-size="10" font-weight="700" fill="var(--text-main)" text-anchor="middle"><?= $val ?></text>
                <text x="<?= $px ?>" y="160" font-size="11" fill="var(--text-muted)" text-anchor="middle"><?= $daysLabel[$i] ?></text>
            <?php endforeach; ?>
        </svg>
    </div>

<<<<<<< HEAD
    <div class="panel" style="margin-bottom:0">
=======
    <div class="panel mb-0">
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        <div class="panel-head">
            <h3>🗂 <?= e(t('recent_fu')) ?></h3>
            <a href="followups.php" class="link-more"><?= e(t('see_all')) ?></a>
        </div>
        <div class="tablewrap">
            <table>
                <tr>
                    <th><?= e(t('date')) ?></th>
                    <th><?= e(t('company')) ?></th>
                    <th>PIC</th>
                    <th>Sales</th>
                    <th><?= e(t('status')) ?></th>
                </tr>
                <?php foreach ($recentFollowups as $rf): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($rf['activity_datetime'])) ?></td>
                        <td><b><?= e($rf['company_name']) ?></b></td>
                        <td><?= e($rf['contact_person'] ?? '-') ?></td>
                        <td><?= e($rf['sales_name'] ?? '-') ?></td>
                        <td><span class="badge <?= e($rf['pipeline_status']) ?>"><?= e($rf['pipeline_status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recentFollowups): ?>
                    <tr><td colspan="5" class="empty">Belum ada aktivitas follow-up pada periode ini.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<div class="grid-2">
<<<<<<< HEAD
    <div class="panel" style="margin-bottom:0">
=======
    <div class="panel mb-0">
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        <div class="panel-head">
            <h3>📈 <?= e(t('sales_perf')) ?></h3>
        </div>
        <div class="sales-list">
            <?php foreach ($salesStats as $sl): ?>
                <div class="sales-item">
<<<<<<< HEAD
                    <div class="sales-avatar" style="overflow:hidden">
                        <?php if (!empty($sl['avatar']) && file_exists(__DIR__ . '/' . $sl['avatar'])): ?>
                            <img src="<?= e($sl['avatar']) ?>" alt="PP" style="width:100%;height:100%;object-fit:cover">
=======
                    <div class="sales-avatar">
                        <?php if (!empty($sl['avatar']) && file_exists(__DIR__ . '/' . $sl['avatar'])): ?>
                            <img src="<?= e($sl['avatar']) ?>" alt="PP" class="sales-avatar-img">
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
                        <?php else: ?>
                            <?= strtoupper(substr($sl['full_name'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div>
<<<<<<< HEAD
                        <strong style="display:block;font-size:14px;color:var(--text-main)"><?= e($sl['full_name']) ?></strong>
                        <span style="font-size:12px;font-weight:700;color:var(--blue-600);display:block"><?= (int)$sl['total_leads'] ?> Leads</span>
                        <small style="font-size:12px;font-weight:800;color:var(--emerald-600)">Rp <?= number_format($sl['total_omzet'], 0, ',', '.') ?></small>
=======
                        <strong class="sales-name-text"><?= e($sl['full_name']) ?></strong>
                        <span class="sales-leads-text"><?= (int)$sl['total_leads'] ?> Leads</span>
                        <small class="sales-omzet-text">Rp <?= number_format($sl['total_omzet'], 0, ',', '.') ?></small>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$salesStats): ?>
<<<<<<< HEAD
                <p style="font-size:13px;color:var(--text-muted)">Belum ada akun Sales aktif.</p>
=======
                <p class="text-muted-sm">Belum ada akun Sales aktif.</p>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
            <?php endif; ?>
        </div>
    </div>

    <div class="welcome-card">
        <div>
            <h4>💡 <?= e(t('welcome_title')) ?></h4>
            <p><?= e(t('welcome_desc')) ?></p>
        </div>
<<<<<<< HEAD
        <div style="font-size:48px">📦</div>
    </div>
</div>

<?php require 'footer.php'; ?>
=======
        <div class="welcome-emoji">📦</div>
    </div>
</div>

<?php require 'footer.php'; ?>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
