<?php
require __DIR__ . '/src/db.php';

$newHash = password_hash("admin123", PASSWORD_DEFAULT);

$pdo->prepare("UPDATE admins SET password_hash=? WHERE username='admin'")
    ->execute([$newHash]);

echo "Password reset to: admin123";
?>
