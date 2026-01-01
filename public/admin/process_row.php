<?php
// public/admin/process_row.php
require_once __DIR__ . '/../../src/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;
$remarks = $_POST['remarks'] ?? null;
if ($id && $status) {
  $stmt = $pdo->prepare("UPDATE requests SET status = ?, remarks = ? WHERE id = ?");
  $stmt->execute([$status, $remarks, $id]);
  $pdo->prepare("INSERT INTO audit_logs (actor, action, details) VALUES (?, ?, ?)")->execute([$_SESSION['admin_username'] ?? 'admin', 'update_status', "id:$id status:$status remarks:$remarks"]);
}
header('Location: bulk_view.php?file_id=' . ($_GET['file_id'] ?? $_POST['file_id'] ?? ''));
