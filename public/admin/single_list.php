<?php
// public/admin/single_list.php
require_once __DIR__ . '/../../src/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// FILTER STATUS + TICKET
$statusFilter = $_GET['status'] ?? 'all';
$ticketFilter = $_GET['ticket'] ?? '';

$sql = "SELECT * FROM requests WHERE source='single'";
$params = [];

if ($statusFilter !== 'all') {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
}

if (!empty($ticketFilter)) {
    $sql .= " AND ticket_id = ?";
    $params[] = $ticketFilter;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();

/* ===== LOAD DROPDOWN DATA ===== */
$departments = $pdo->query("SELECT name FROM departments ORDER BY name")->fetchAll();
$districts   = $pdo->query("SELECT name FROM districts ORDER BY name")->fetchAll();

?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Single Requests | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/custom.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

  <div class="card p-3">
    <div class="d-flex mb-3">
      <h4>Single Registration Requests</h4>
      <a href="dashboard.php" class="btn btn-outline-secondary ms-auto">Back</a>
    </div>

    <!-- FILTER BUTTONS -->
    <div class="mb-3">
      <a href="single_list.php?status=all" class="btn btn-sm btn-dark">All</a>
      <a href="single_list.php?status=Created" class="btn btn-sm btn-secondary">Created</a>
      <a href="single_list.php?status=Processing" class="btn btn-sm btn-warning">Processing</a>
      <a href="single_list.php?status=Hold" class="btn btn-sm btn-info">Hold</a>
      <a href="single_list.php?status=Approved" class="btn btn-sm btn-success">Approved</a>
      <a href="single_list.php?status=Rejected" class="btn btn-sm btn-danger">Rejected</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead>
          <tr>
            <th>Ticket</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Status</th>
            <th>Department</th>
            <th>District</th>
            <th>Remarks</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
        <?php if (count($requests) == 0): ?>
          <tr><td colspan="8" class="text-center text-muted">No requests found</td></tr>
        <?php endif; ?>

        <?php foreach ($requests as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['ticket_id']); ?></td>
            <td><?= htmlspecialchars($r['name']); ?></td>
            <td><?= htmlspecialchars($r['mobile']); ?></td>

            <td>
              <span class="badge 
                <?php 
                echo match($r['status']) {
                  'Created' => 'bg-secondary',
                  'Processing' => 'bg-warning text-dark',
                  'Hold' => 'bg-info text-dark',
                  'Approved' => 'bg-success',
                  'Rejected' => 'bg-danger',
                  default => 'bg-dark'
                };
                ?>">
                <?= $r['status'] ?>
              </span>
            </td>

            <td><?= htmlspecialchars($r['department'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['district'] ?? '-') ?></td>

            <td><?= htmlspecialchars($r['remarks']); ?></td>

            <td style="min-width:380px;">
              <form method="post" action="update_status.php" class="d-flex gap-1">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">

                <!-- STATUS -->
                <select name="status" class="form-select form-select-sm" required>
                  <option value="Processing" <?= $r['status']=='Processing'?'selected':'' ?>>Processing</option>
                  <option value="Hold" <?= $r['status']=='Hold'?'selected':'' ?>>Hold</option>
                  <option value="Approved" <?= $r['status']=='Approved'?'selected':'' ?>>Approved</option>
                  <option value="Rejected" <?= $r['status']=='Rejected'?'selected':'' ?>>Rejected</option>
                </select>

                <!-- DEPARTMENT -->
                <select name="department" class="form-select form-select-sm" required>
                  <option value="">Department</option>
                  <?php foreach ($departments as $d): ?>
                    <option value="<?= htmlspecialchars($d['name']) ?>"
                      <?= ($r['department'] ?? '') == $d['name'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($d['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>

                <!-- DISTRICT -->
                <select name="district" class="form-select form-select-sm" required>
                  <option value="">District</option>
                  <?php foreach ($districts as $dist): ?>
                    <option value="<?= htmlspecialchars($dist['name']) ?>"
                      <?= ($r['district'] ?? '') == $dist['name'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($dist['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>

                <!-- REMARKS -->
                <input type="text" name="remarks"
                       class="form-control form-control-sm"
                       value="<?= htmlspecialchars($r['remarks']) ?>"
                       placeholder="Remarks">

                <button class="btn btn-sm btn-primary">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>

      </table>
    </div>

  </div>

</div>
</body>
</html>
