<?php
require_once __DIR__ . '/../../src/db.php';
session_start();

$err = '';

if ($_POST) {

    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$u]);
    $a = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($a && password_verify($p, $a['password_hash'])) {
        $_SESSION['admin_id'] = $a['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $err = "Invalid credentials";
    }
}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #eef2f7, #dbe4f3);
}

/* card styling */
.login-card {
    max-width: 420px;
    margin: auto;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.10);
    animation: fadeIn 0.6s ease;
}

/* inputs */
.login-card input {
    border-radius: 10px;
}

/* button */
.login-card button {
    border-radius: 10px;
    font-weight: 600;
}

/* heading */
.login-card h4 {
    color: #2c3e50;
}

/* back link */
.login-card a {
    text-decoration: none;
}

/* animation */
@keyframes fadeIn {
  from {
    transform: translateY(25px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}
</style>
</head>

<body>

<div class="container py-5">

<div class="card login-card p-4">

<h4 class="text-center fw-bold mb-3">Admin Login</h4>

<?php if ($err): ?>
<div class="alert alert-danger text-center"><?= $err ?></div>
<?php endif; ?>

<form method="post">

<input class="form-control mb-2" 
       name="username"
       placeholder="Username"
       required>

<input class="form-control mb-3"
       type="password"
       name="password"
       placeholder="Password"
       required>

<button class="btn btn-primary w-100">
    Login
</button>

</form>

<hr>

<div class="text-center">
<a href="../index.php" class="btn btn-outline-secondary">
    ← Back to Website
</a>
</div>

</div>

</div>

</body>
</html>
