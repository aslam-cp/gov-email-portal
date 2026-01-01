<?php
// public/single_request.php

require_once __DIR__ . '/../src/db.php';

/* LOAD DROPDOWNS */
$departments = $pdo->query("SELECT name FROM departments ORDER BY name")->fetchAll();
$districts   = $pdo->query("SELECT name FROM districts ORDER BY name")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Single Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-4">
    <h4>Single Registration</h4>

    <form id="singleForm">
      <div class="row g-2">

        <div class="col-md-6">
          <input class="form-control" name="name" placeholder="Full name" required>
        </div>

        <div class="col-md-6">
          <input class="form-control" name="designation" placeholder="Designation">
        </div>

        <!-- DEPARTMENT DROPDOWN -->
        <div class="col-md-6">
          <select class="form-select" name="department" required>
            <option value="">Select Department</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= htmlspecialchars($d['name']) ?>">
                <?= htmlspecialchars($d['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <input class="form-control" name="pen_emp_id" placeholder="PEN / Emp ID">
        </div>

        <div class="col-md-12">
          <input class="form-control" name="office_address" placeholder="Office address">
        </div>

        <div class="col-md-6">
          <input class="form-control" name="office_location" placeholder="Office location">
        </div>

        <!-- DISTRICT DROPDOWN -->
        <div class="col-md-6">
          <select class="form-select" name="district" required>
            <option value="">Select District</option>
            <?php foreach ($districts as $dist): ?>
              <option value="<?= htmlspecialchars($dist['name']) ?>">
                <?= htmlspecialchars($dist['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <input class="form-control" name="mobile" placeholder="Mobile (10 digits)" required>
        </div>

        <div class="col-md-6">
          <input class="form-control" name="preferred_mail" placeholder="Preferred mail id (max 30 chars)">
        </div>

        <div class="col-md-6">
          <input class="form-control" name="communication_mail" placeholder="Communication mail">
        </div>

        <div class="col-md-6">
          <input class="form-control" name="communication_mobile" placeholder="Communication mobile">
        </div>

        <div class="col-md-6">
          <input class="form-control" name="registered_mobile" placeholder="Registered mobile">
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary" type="submit">Submit</button>
        <a href="index.php" class="btn btn-link">Back</a>
      </div>

    </form>

    <div id="result" class="mt-3"></div>
  </div>
</div>


<script>
document.getElementById('singleForm').addEventListener('submit', async function(e){
  e.preventDefault();

  const form = new FormData(this);

  const res = await fetch('../src/public_submit.php', {
    method:'POST',
    body: form
  });

  const json = await res.json();

  if (json.ok) {
    document.getElementById('result').innerHTML =
      `<div class="alert alert-success">
         Request created. Ticket ID: <strong>${json.ticket}</strong>
       </div>`;
    this.reset();
  } else {
    document.getElementById('result').innerHTML =
      `<div class="alert alert-danger">
         ${json.msg || 'Error'}
       </div>`;
  }
});
</script>

</body>
</html>
