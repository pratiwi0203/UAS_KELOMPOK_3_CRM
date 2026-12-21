<?php
session_start();
$host = 'localhost';
$db   = 'mini_crm_wjl';
$user = 'root';
$pass = '1234';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa konfigurasi di config.php: ' . htmlspecialchars($e->getMessage()));
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function login_required() {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function is_admin() {
    return !empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'Admin';
}

function admin_required() {
    login_required();
    if (!is_admin()) {
        header('Location: index.php');
        exit;
    }
}

function generate_code(PDO $pdo, string $table, string $col, string $prefix): string {
    $max = (int)$pdo->query("SELECT COALESCE(MAX(CAST(SUBSTRING($col, " . (strlen($prefix) + 2) . ") AS UNSIGNED)), 0) FROM $table")->fetchColumn();
    return $prefix . '-' . str_pad((string)($max + 1), 4, '0', STR_PAD_LEFT);
}

// Otomatis atur password admin menjadi admin1234 saat halaman dibuka
$cekAdmin = $pdo->query("SELECT password_hash FROM users WHERE username = 'admin'")->fetchColumn();
if ($cekAdmin !== false && !password_verify('admin1234', $cekAdmin)) {
    $hashBaru = password_hash('admin1234', PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password_hash = ?, account_status = 'Aktif' WHERE username = 'admin'")->execute([$hashBaru]);
}

// Otomatis tambahkan kolom avatar pada tabel users jika belum ada
$cekColAvatar = $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'")->fetch();
if (!$cekColAvatar) {
    $pdo->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER phone");
}

// Pengaturan Bahasa (ID / EN)
if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'id';

function t(string $key): string {
    global $LANG;
    $dict = [
        'id' => [
            'dashboard'       => 'Dashboard',
            'users'           => 'Users',
            'contacts'        => 'Contacts',
            'leads'           => 'Leads',
            'followups'       => 'Follow-ups',
            'reports'         => 'Laporan',
            'profile'         => 'Profil Saya',
            'logout'          => 'Keluar',
            'search_ph'       => 'Cari pelanggan, lead, atau perusahaan...',
            'dash_admin'      => 'Dashboard Admin',
            'dash_sales'      => 'Dashboard Sales',
            'dash_sub'        => 'Ringkasan data pelanggan, sales revenue, dan aktivitas tim',
            'period'          => 'Periode',
            'this_month'      => 'Bulan Ini',
            'last_month'      => 'Bulan Lalu',
            'last_30'         => '30 Hari Terakhir',
            'this_year'       => 'Tahun Ini',
            'all_time'        => 'Semua Waktu',
            'custom_range'    => 'Rentang Tanggal Custom',
            'apply'           => 'Terapkan',
            'total_contacts'  => 'Total Contacts',
            'sub_contacts'    => 'Data master terdaftar',
            'total_leads'     => 'Total Leads',
            'sub_leads'       => 'Peluang penjualan',
            'today_fu'        => 'Follow-up Hari Ini',
            'sub_fu'          => 'Aktivitas tindak lanjut',
            'leads_won'       => 'Leads Won',
            'sub_won'         => 'Terkonversi Customer',
            'sales_revenue'   => 'Sales Revenue',
            'sub_rev'         => 'Pendapatan deal berhasil',
            'pipeline'        => 'Sales Pipeline',
            'see_detail'      => 'Lihat Detail →',
            'fu_chart'        => 'Aktivitas Follow-up (Minggu Ini)',
            'see_chart'       => 'Lihat Grafik →',
            'recent_fu'       => 'Follow-up Terbaru',
            'see_all'         => 'Lihat Semua →',
            'date'            => 'Tanggal',
            'company'         => 'Perusahaan',
            'status'          => 'Status',
            'sales_perf'      => 'Sales Revenue & Performa Tim',
            'welcome_title'   => 'Selamat datang di Mini CRM WAJATRI!',
            'welcome_desc'    => 'Kelola pelanggan, pantau sales revenue, dan tingkatkan hubungan bisnis bersama kami.',
            'edit_profile'    => 'Edit Profil & Password',
            'manage_users'    => 'Kelola Pengguna',
            'notif_title'     => 'Notifikasi',
            'mark_read'       => 'Tandai dibaca',
            'no_notif'        => 'Semua beres! Tidak ada notifikasi tertunda.',
        ],
        'en' => [
            'dashboard'       => 'Dashboard',
            'users'           => 'Users',
            'contacts'        => 'Contacts',
            'leads'           => 'Leads',
            'followups'       => 'Follow-ups',
            'reports'         => 'Reports',
            'profile'         => 'My Profile',
            'logout'          => 'Logout',
            'search_ph'       => 'Search customers, leads, or companies...',
            'dash_admin'      => 'Admin Dashboard',
            'dash_sales'      => 'Sales Dashboard',
            'dash_sub'        => 'Overview of customers, sales revenue, and team activities',
            'period'          => 'Period',
            'this_month'      => 'This Month',
            'last_month'      => 'Last Month',
            'last_30'         => 'Last 30 Days',
            'this_year'       => 'This Year',
            'all_time'        => 'All Time',
            'custom_range'    => 'Custom Date Range',
            'apply'           => 'Apply',
            'total_contacts'  => 'Total Contacts',
            'sub_contacts'    => 'Registered master data',
            'total_leads'     => 'Total Leads',
            'sub_leads'       => 'Sales opportunities',
            'today_fu'        => 'Today\'s Follow-ups',
            'sub_fu'          => 'Follow-up activities',
            'leads_won'       => 'Leads Won',
            'sub_won'         => 'Converted to Customer',
            'sales_revenue'   => 'Sales Revenue',
            'sub_rev'         => 'Closed-won deal revenue',
            'pipeline'        => 'Sales Pipeline',
            'see_detail'      => 'View Details →',
            'fu_chart'        => 'Follow-up Activity (This Week)',
            'see_chart'       => 'View Chart →',
            'recent_fu'       => 'Recent Follow-ups',
            'see_all'         => 'View All →',
            'date'            => 'Date',
            'company'         => 'Company',
            'status'          => 'Status',
            'sales_perf'      => 'Sales Revenue & Team Performance',
            'welcome_title'   => 'Welcome to Mini CRM WAJATRI!',
            'welcome_desc'    => 'Manage customers, track sales revenue, and grow your packaging business.',
            'edit_profile'    => 'Edit Profile & Password',
            'manage_users'    => 'Manage Users',
            'notif_title'     => 'Notifications',
            'mark_read'       => 'Mark as read',
            'no_notif'        => 'All caught up! No pending notifications.',
        ],
    ];
    return $dict[$LANG][$key] ?? $key;
<<<<<<< HEAD
}
=======
}
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
