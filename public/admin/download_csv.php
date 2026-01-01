<?php
// public/admin/download_csv.php
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
session_start();
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$file_id = $_GET['file_id'] ?? null;
if (!$file_id) { header('Location: dashboard.php'); exit; }

$stmt = $pdo->prepare("SELECT r.* FROM requests r JOIN request_file_map m ON r.id = m.request_id WHERE m.file_id = ?");
$stmt->execute([$file_id]);
$rows = $stmt->fetchAll();

$csvRows = [];
// header
$csvRows[] = ['ticket_id','name','designation','department','pen_emp_id','office_address','office_location','district','mobile','dob','retirement_date','preferred_mail','communication_mail','communication_mobile','registered_mobile','status','remarks'];
foreach ($rows as $r) {
  $csvRows[] = [
    $r['ticket_id'],$r['name'],$r['designation'],$r['department'],$r['pen_emp_id'],$r['office_address'],$r['office_location'],$r['district'],$r['mobile'],$r['dob'],$r['retirement_date'],$r['preferred_mail'],$r['communication_mail'],$r['communication_mobile'],$r['registered_mobile'],$r['status'],$r['remarks']
  ];
}

download_csv("processed_file_{$file_id}.csv", $csvRows);
