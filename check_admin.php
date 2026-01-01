<?php
require __DIR__ . '/src/db.php';

$stmt = $pdo->query("SELECT id, username, password_hash, role FROM admins");
$data = $stmt->fetchAll();

echo "<pre>";
print_r($data);
echo "</pre>";
?>