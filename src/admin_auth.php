<?php
// src/admin_auth.php
require __DIR__ . '/db.php';
session_start();

function admin_login($username, $password) {
  global $pdo;
  $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->execute([$username]);
  $a = $stmt->fetch();
  if (!$a) return false;
  if (password_verify($password, $a['password_hash'])) {
    $_SESSION['admin_id'] = $a['id'];
    $_SESSION['admin_username'] = $a['username'];
    return true;
  }
  return false;
}
function admin_check() {
  return isset($_SESSION['admin_id']);
}
