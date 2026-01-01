<?php
// public/admin/dashboard.php
require_once __DIR__ . '/../../src/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$countsNew = $pdo->query("SELECT 
  SUM(status='Created') as created,
  SUM(status='Processing') as processing,
  SUM(status='Hold') as hold,
  SUM(status='Approved') as approved,
  SUM(status='Rejected') as rejected
  FROM requests WHERE DATE(created_at)=CURDATE()")->fetch();

$countsAll = $pdo->query("SELECT 
  SUM(status='Created') as created,
  SUM(status='Processing') as processing,
  SUM(status='Hold') as hold,
  SUM(status='Approved') as approved,
  SUM(status='Rejected') as rejected
  FROM requests")->fetch();

$recent = $pdo->query("SELECT * FROM requests ORDER BY created_at DESC LIMIT 50")->fetchAll();
$files = $pdo->query("SELECT * FROM uploaded_files ORDER BY created_at DESC LIMIT 20")->fetchAll();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>

<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body { background:#f3f6fb; }
  .stat-card {
    border-radius:12px;
    text-align:center;
    padding:15px;
    background:#fff;
    box-shadow:0 3px 7px rgba(0,0,0,0.06);
    min-width:110px;
  }
</style>

</head>
<body>

<div class="container py-4">

<div class="card shadow-sm p-4 border-0">

<div class="d-flex align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Admin Dashboard</h3>
    <a href="logout.php" class="btn btn-outline-secondary btn-sm ms-auto">Logout</a>
</div>

<!-- COUNTS -->
<div class="row g-3">

<div class="col-md-6">
<h6 class="fw-bold mb-2">Today's Requests</h6>
<div class="d-flex flex-wrap gap-2">
<div class="stat-card">Created <div class="fw-bold"><?= $countsNew['created'] ?></div></div>
<div class="stat-card">Processing <div class="fw-bold"><?= $countsNew['processing'] ?></div></div>
<div class="stat-card">Hold <div class="fw-bold"><?= $countsNew['hold'] ?></div></div>
<div class="stat-card">Approved <div class="fw-bold"><?= $countsNew['approved'] ?></div></div>
<div class="stat-card">Rejected <div class="fw-bold"><?= $countsNew['rejected'] ?></div></div>
</div>
</div>

<div class="col-md-6">
<h6 class="fw-bold mb-2">Overall Requests</h6>
<div class="d-flex flex-wrap gap-2">
<div class="stat-card">Created <div class="fw-bold"><?= $countsAll['created'] ?></div></div>
<div class="stat-card">Processing <div class="fw-bold"><?= $countsAll['processing'] ?></div></div>
<div class="stat-card">Hold <div class="fw-bold"><?= $countsAll['hold'] ?></div></div>
<div class="stat-card">Approved <div class="fw-bold"><?= $countsAll['approved'] ?></div></div>
<div class="stat-card">Rejected <div class="fw-bold"><?= $countsAll['rejected'] ?></div></div>
</div>
</div>

</div>

<div class="my-4">
<a href="export_csv.php" class="btn btn-success shadow-sm">
    ⬇ Download Full CSV Report
</a>
</div>

<hr class="my-4">

<!-- RECENT REQUESTS -->
<h5 class="fw-bold mb-3">Recent Requests</h5>
<div class="table-responsive">
<table class="table table-striped table-hover table-bordered align-middle">

<thead class="table-dark">
<tr>
  <th>Ticket</th>
  <th>Name</th>
  <th>Mobile</th>
  <th>Source</th>
  <th>Status</th>
  <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($recent as $r): ?>

<tr>
<td><?= htmlspecialchars($r['ticket_id']) ?></td>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= htmlspecialchars($r['mobile']) ?></td>

<td>
<span class="badge bg-info text-dark">
<?= strtoupper($r['source']) ?>
</span>
</td>

<td>
<span class="badge 
<?php
 echo match($r['status']){
   'Approved' => 'bg-success',
   'Rejected' => 'bg-danger',
   'Hold' => 'bg-info text-dark',
   'Processing' => 'bg-warning text-dark',
   default => 'bg-secondary'
 };
?>">
<?= $r['status'] ?>
</span>
</td>

<td>
<a href="view_request.php?ticket=<?= urlencode($r['ticket_id']) ?>" 
   class="btn btn-sm btn-outline-primary">
   View
</a>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>


<hr class="my-4">

<!-- UPLOADED FILES -->
<h5 class="fw-bold mb-3">Uploaded Bulk Files</h5>

<div class="table-responsive">
<table class="table table-striped table-bordered align-middle table-hover">

<thead class="table-dark">
<tr>
  <th>File</th>
  <th>Status</th>
  <th>Total</th>
  <th>Success</th>
  <th>Failed</th>
  <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($files as $f): ?>
<tr>

<td><?= htmlspecialchars($f['original_name']) ?></td>

<td>
<span class="badge <?= $f['status']=='Processed'?'bg-success':'bg-warning text-dark' ?>">
<?= $f['status'] ?>
</span>
</td>

<td><?= $f['total_rows'] ?></td>
<td><?= $f['success_rows'] ?></td>
<td><?= $f['failed_rows'] ?></td>

<td>

<a href="bulk_view.php?file_id=<?= $f['id'] ?>" 
   class="btn btn-sm btn-outline-primary">
   Open
</a>

<?php if ($f['status'] === 'Queued'): ?>

<form method="post" action="process_file.php" class="d-inline">
<input type="hidden" name="file_id" value="<?= $f['id'] ?>">
<button class="btn btn-sm btn-primary">
   Process
</button>
</form>

<?php else: ?>

<a href="download_csv.php?file_id=<?= $f['id'] ?>" 
   class="btn btn-sm btn-outline-success">
   Download CSV
</a>

<?php endif; ?>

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
