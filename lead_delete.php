<?php
require_once 'config.php';
login_required();

$id  = (int)($_GET['id'] ?? 0);
$uid = (int)$_SESSION['user']['id'];

if (is_admin()) {
    $pdo->prepare("DELETE FROM leads WHERE lead_id = ?")->execute([$id]);
} else {
    $pdo->prepare("DELETE FROM leads WHERE lead_id = ? AND assigned_sales_id = ?")->execute([$id, $uid]);
}

header('Location: leads.php');
exit;