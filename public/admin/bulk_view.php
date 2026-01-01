<?php
// public/admin/bulk_view.php
require_once __DIR__ . '/../../src/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$file_id = $_GET['file_id'] ?? null;
if (!$file_id) { header('Location: dashboard.php'); exit; }

$rows = $pdo->prepare("SELECT r.* FROM requests r JOIN request_file_map m ON r.id = m.request_id WHERE m.file_id = ? ORDER BY r.id");
$rows->execute([$file_id]);
$rows = $rows->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Bulk File View</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-3">
    <h4>File Rows</h4>
    <form method="post" action="process_row.php">
    <table class="table">
      <thead><tr><th>#</th><th>Ticket</th><th>Name</th><th>Mobile</th><th>Status</th><th>Remarks</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['ticket_id']) ?></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['mobile']) ?></td>
          <td><?= $r['status'] ?></td>
          <td><?= htmlspecialchars($r['remarks']) ?></td>
          <td>
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <select name="status" class="form-select form-select-sm">
              <option value="Processing">Processing</option>
              <option value="Hold">Hold</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
            </select>
            <input type="text" name="remarks" placeholder="Remark" class="form-control form-control-sm mt-1">
            <button class="btn btn-sm btn-primary mt-1" type="submit">Update</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </form>
    <a class="btn btn-outline-secondary" href="dashboard.php">Back</a>
    <a class="btn btn-success" href="download_csv.php?file_id=<?= $file_id ?>">Download CSV</a>
  </div>
</div>
</body></html>
