<<<<<<< HEAD
<?php require 'config.php';login_required();$pdo->prepare("DELETE FROM leads WHERE lead_id=?")->execute([(int)($_GET['id']??0)]);header('Location:leads.php');exit;
=======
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
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
