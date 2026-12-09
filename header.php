<?php
require_once 'config.php';
$title = $title ?? 'Dashboard';
$cur = basename($_SERVER['PHP_SELF']);
$uid = (int)($_SESSION['user']['id'] ?? 0);
$whereNotif = is_admin() ? "1=1" : "l.assigned_sales_id = $uid";

// 1. Jadwal follow-up berikutnya yang jatuh tempo hari ini atau sudah lewat
$dueFollowups = $pdo->query("
    SELECT f.followup_id, f.next_action, f.next_followup_at, c.company_name, l.lead_code
    FROM followups f
    JOIN leads l ON l.lead_id = f.lead_id
    JOIN contacts c ON c.contact_id = l.contact_id
    WHERE f.next_followup_at IS NOT NULL
      AND DATE(f.next_followup_at) <= CURDATE()
      AND l.pipeline_status NOT IN ('Won', 'Lost')
      AND $whereNotif
    ORDER BY f.next_followup_at DESC
    LIMIT 5
")->fetchAll();

// 2. Lead baru (New) yang belum ditindaklanjuti
$newLeadsNotif = $pdo->query("
    SELECT l.lead_id, l.lead_code, l.lead_title, c.company_name, l.created_at
    FROM leads l
    JOIN contacts c ON c.contact_id = l.contact_id
    WHERE l.pipeline_status = 'New' AND $whereNotif
    ORDER BY l.created_at DESC
    LIMIT 5
")->fetchAll();

$totalNotif = count($dueFollowups) + count($newLeadsNotif);
$avatarBg   = $_SESSION['user']['color'] ?? '#dbeafe';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title) ?> | Mini CRM WAJATRI</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="layout">
    <aside class="side">
        <div class="brand-box">
            <?php if (file_exists(__DIR__ . '/assets/logo.png')): ?>
                <img src="assets/logo.png" alt="Logo WAJATRI" class="sidebar-logo-img">
            <?php else: ?>
                <span class="sidebar-logo-fallback">W</span>
            <?php endif; ?>
            <div class="brand-text">
                <div class="brand-logo">WAJATRI</div>
                <div class="brand-sub">PT Wangsa Jatra Lestari</div>
            </div>
        </div>
        <div class="app-title">Mini CRM</div>
        <div class="app-sub">Packaging Solutions</div>

        <a href="index.php" class="<?= $cur === 'index.php' ? 'active' : '' ?>">▦ Dashboard</a>
        <?php if (is_admin()): ?>
            <a href="users.php" class="<?= $cur === 'users.php' ? 'active' : '' ?>">👥 Users</a>
        <?php endif; ?>
        <a href="contacts.php" class="<?= in_array($cur, ['contacts.php', 'contact_form.php']) ? 'active' : '' ?>">📇 Contacts</a>
        <a href="leads.php" class="<?= in_array($cur, ['leads.php', 'lead_form.php']) ? 'active' : '' ?>">🎯 Leads</a>
        <a href="followups.php" class="<?= in_array($cur, ['followups.php', 'followup_form.php']) ? 'active' : '' ?>">📅 Follow-ups</a>
        <a href="reports.php" class="<?= $cur === 'reports.php' ? 'active' : '' ?>">📊 Laporan</a>
        <a href="profile.php" class="<?= $cur === 'profile.php' ? 'active' : '' ?>">👤 Profil Saya</a>
        <hr>
        <a href="logout.php">↪ Keluar</a>
    </aside>

    <main class="main">
        <header class="top">
            <form class="search-bar" action="contacts.php" method="get">
                <span>🔍</span>
                <input type="text" name="q" placeholder="Cari pelanggan, lead, atau perusahaan...">
            </form>

            <div class="top-right">
                <!-- Dropdown Notifikasi Interaktif -->
                <div class="dropdown-wrap">
                    <div class="notif-btn" id="notifTrigger" title="Notifikasi">
                        🔔
                        <?php if ($totalNotif > 0): ?>
                            <span class="notif-dot" id="notifBadge"><?= $totalNotif ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="dropdown-menu notif-panel" id="notifMenu">
                        <div class="notif-header">
                            <span>Notifikasi (<?= $totalNotif ?>)</span>
                            <?php if ($totalNotif > 0): ?>
                                <button type="button" onclick="markRead()" class="notif-mark-btn">
                                    Tandai dibaca
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="notif-list">
                            <?php foreach ($dueFollowups as $df): ?>
                                <a href="followups.php" class="notif-item">
                                    <span class="notif-tag-amber">⏰ Jadwal Follow-up</span>
                                    <div class="notif-item-title"><?= e($df['company_name']) ?> (<?= e($df['lead_code']) ?>)</div>
                                    <small><?= e($df['next_action'] ?: 'Waktunya tindak lanjut') ?> · <?= date('d M H:i', strtotime($df['next_followup_at'])) ?></small>
                                </a>
                            <?php endforeach; ?>

                            <?php foreach ($newLeadsNotif as $nl): ?>
                                <a href="leads.php?status=New" class="notif-item">
                                    <span class="notif-tag-blue">🎯 Lead Baru (New)</span>
                                    <div class="notif-item-title"><?= e($nl['company_name']) ?></div>
                                    <small>[<?= e($nl['lead_code']) ?>] <?= e($nl['lead_title']) ?></small>
                                </a>
                            <?php endforeach; ?>

                            <?php if ($totalNotif === 0): ?>
                                <div class="notif-empty">
                                    🎉 Semua beres! Tidak ada notifikasi tertunda.
                                </div>
                            <?php endif; ?>
                        </div>
                        <a href="followups.php" class="notif-footer">Lihat Semua Aktivitas →</a>
                    </div>
                </div>

                <!-- Dropdown Profil Interaktif -->
                <div class="dropdown-wrap">
                    <div class="user-pill" id="profileTrigger">
                        <div class="avatar-circle" style="background:<?= e($avatarBg) ?>">
                            <?= strtoupper(substr($_SESSION['user']['name'] ?? 'A', 0, 1)) ?>
                        </div>
                        <span><?= e($_SESSION['user']['name'] ?? 'Administrator') ?> ▾</span>
                    </div>

                    <div class="dropdown-menu profile-panel" id="profileMenu">
                        <div class="profile-header-info">
                            <div class="profile-header-name"><?= e($_SESSION['user']['name'] ?? 'User') ?></div>
                            <div class="profile-header-role">Role: <b><?= e($_SESSION['user']['role'] ?? 'Sales') ?></b></div>
                        </div>
                        <a href="profile.php">👤 Edit Profil & Password</a>
                        <?php if (is_admin()): ?>
                            <a href="users.php">👥 Kelola Pengguna</a>
                        <?php endif; ?>
                        <hr>
                        <a href="logout.php" class="text-danger">↪ Keluar</a>
                    </div>
                </div>
            </div>
        </header>
        <div class="content">

<script>
const notifTrigger   = document.getElementById('notifTrigger');
const notifMenu      = document.getElementById('notifMenu');
const profileTrigger = document.getElementById('profileTrigger');
const profileMenu    = document.getElementById('profileMenu');

notifTrigger.addEventListener('click', (e) => {
    e.stopPropagation();
    profileMenu.classList.remove('show');
    notifMenu.classList.toggle('show');
});

profileTrigger.addEventListener('click', (e) => {
    e.stopPropagation();
    notifMenu.classList.remove('show');
    profileMenu.classList.toggle('show');
});

document.addEventListener('click', () => {
    notifMenu.classList.remove('show');
    profileMenu.classList.remove('show');
});

function markRead() {
    const badge = document.getElementById('notifBadge');
    if (badge) badge.style.display = 'none';
}
</script>
