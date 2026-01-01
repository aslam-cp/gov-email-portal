<?php
require_once __DIR__.'/../../src/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$ticket = $_GET['ticket'] ?? '';

if (!$ticket) {
    die('No ticket specified');
}

$stmt = $pdo->prepare("SELECT * FROM requests WHERE ticket_id=?");
$stmt->execute([$ticket]);
$r = $stmt->fetch();

if (!$r) {
    die('Request not found');
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>View Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
  <div class="card p-4">

    <div class="d-flex mb-3">
      <h4>Full Request Details</h4>
      <a href="dashboard.php" class="btn btn-outline-secondary ms-auto">Back</a>
    </div>

    <table class="table table-bordered">

      <tr><th>Ticket ID</th><td><?= htmlspecialchars($r['ticket_id']) ?></td></tr>
      <tr><th>Name</th><td><?= htmlspecialchars($r['name']) ?></td></tr>
      <tr><th>Designation</th><td><?= htmlspecialchars($r['designation']) ?></td></tr>
      <tr><th>PEN / Emp ID</th><td><?= htmlspecialchars($r['pen_emp_id']) ?></td></tr>

      <tr><th>Department</th><td><?= htmlspecialchars($r['department']) ?></td></tr>
      <tr><th>District</th><td><?= htmlspecialchars($r['district']) ?></td></tr>

      <tr><th>Office Address</th><td><?= htmlspecialchars($r['office_address']) ?></td></tr>
      <tr><th>Office Location</th><td><?= htmlspecialchars($r['office_location']) ?></td></tr>

      <tr><th>Mobile</th><td><?= htmlspecialchars($r['mobile']) ?></td></tr>
      <tr><th>Preferred Mail</th><td><?= htmlspecialchars($r['preferred_mail']) ?></td></tr>
      <tr><th>Communication Mail</th><td><?= htmlspecialchars($r['communication_mail']) ?></td></tr>
      <tr><th>Communication Mobile</th><td><?= htmlspecialchars($r['communication_mobile']) ?></td></tr>
      <tr><th>Registered Mobile</th><td><?= htmlspecialchars($r['registered_mobile']) ?></td></tr>

      <tr><th>Status</th><td><strong><?= htmlspecialchars($r['status']) ?></strong></td></tr>
      <tr><th>Remarks</th><td><?= htmlspecialchars($r['remarks']) ?></td></tr>

      <tr><th>Govt Mail</th><td class="text-success fw-bold">
        <?= $r['govt_mail'] ?: 'Not Generated' ?>
      </td></tr>

      <tr><th>Submitted On</th><td><?= htmlspecialchars($r['created_at']) ?></td></tr>
    </table>


    <div class="mt-3 d-flex gap-2">
      <a href="single_list.php?ticket=<?= urlencode($ticket) ?>" class="btn btn-primary">
        Manage / Approve
      </a>

      <a href="dashboard.php" class="btn btn-secondary">
        Back to Dashboard
      </a>
    </div>

  </div>
</div>

</body>
</html>
