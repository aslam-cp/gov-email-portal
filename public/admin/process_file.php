<?php
// public/admin/process_file.php
require_once __DIR__ . '/../../src/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$file_id = $_POST['file_id'] ?? null;
if (!$file_id) { header('Location: dashboard.php'); exit; }

// call worker (for simplicity include—OK for small files)
require __DIR__ . '/../../src/process_file_worker.php';

header('Location: dashboard.php');