<?php
// src/upload_file.php
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
$config = require __DIR__ . '/config.php';

if (!isset($_FILES['file'])) {
    json_response(['ok'=>false,'msg'=>'No file']);
}

$file = $_FILES['file'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    json_response(['ok'=>false,'msg'=>'Upload error']);
}

if ($file['size'] > $config['max_upload_size']) {
    json_response(['ok'=>false,'msg'=>'File too large']);
}

$uploads = $config['uploads_dir'];
if (!is_dir($uploads)) {
    mkdir($uploads, 0777, true);
}

$saveName = time().'_'.preg_replace('/[^a-zA-Z0-9_\.\-]/','_', $file['name']);
$savePath = $uploads . $saveName;

if (!move_uploaded_file($file['tmp_name'], $savePath)) {
    json_response(['ok'=>false,'msg'=>'Move failed']);
}

$stmt = $pdo->prepare("INSERT INTO uploaded_files 
    (original_name, saved_path, uploader_ip, status) 
    VALUES (?, ?, ?, 'Queued')");

$stmt->execute([
    $file['name'],
    $savePath,
    $_SERVER['REMOTE_ADDR']
]);

$file_id = $pdo->lastInsertId();

json_response(['ok'=>true, 'file_id'=>$file_id]);
