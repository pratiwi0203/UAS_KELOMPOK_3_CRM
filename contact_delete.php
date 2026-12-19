<?php
require_once 'config.php';
login_required();

$id  = (int)($_GET['id'] ?? 0);
$uid = (int)$_SESSION['user']['id'];

// 1. Cek apakah data contact ada & siapa pemiliknya
$q = $pdo->prepare("SELECT assigned_sales_id FROM contacts WHERE contact_id = ?");
$q->execute([$id]);
$contact = $q->fetch();

if (!$contact || (!is_admin() && (int)$contact['assigned_sales_id'] !== $uid)) {
    exit('Akses ditolak atau data tidak ditemukan. <a href="contacts.php">Kembali</a>');
}

// 2. Cek apakah masih memiliki lead
$s = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE contact_id = ?");
$s->execute([$id]);

if ($s->fetchColumn()) {
    exit('Contact masih memiliki lead. Tidak dapat dihapus. <a href="contacts.php">Kembali</a>');
}

// 3. Hapus data
$pdo->prepare("DELETE FROM contacts WHERE contact_id = ?")->execute([$id]);
header('Location: contacts.php');
exit;