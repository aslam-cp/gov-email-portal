<?php
require_once __DIR__ . '/../../src/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id       = $_POST['id'];
$status   = $_POST['status'];
$remarks  = $_POST['remarks'] ?? '';
$department = $_POST['department'] ?? '';
$district   = $_POST['district'] ?? '';

$sql = "UPDATE requests 
        SET status=?, 
            remarks=?, 
            department=?, 
            district=? 
        WHERE id=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$status, $remarks, $department, $district, $id]);

header("Location: single_list.php");
exit;
