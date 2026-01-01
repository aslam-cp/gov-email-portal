<?php
// public/track_status.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Track Status</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-4">
    <h4>Track Request</h4>
    <form id="trackForm">
      <div class="row g-2">
        <div class="col-md-6"><input class="form-control" name="ticket" placeholder="Ticket ID" required></div>
        <div class="col-md-6"><input class="form-control" name="mobile" placeholder="Mobile (used while submitting)" required></div>
      </div>
      <div class="mt-2"><button class="btn btn-primary">Check Status</button></div>
    </form>
    <div id="trackResult" class="mt-3"></div>
  </div>
</div>

<script>
document.getElementById('trackForm').addEventListener('submit', async function(e){
  e.preventDefault();

  const fd = new FormData(this);
  const res = await fetch('../src/get_status.php', { method:'POST', body:fd });
  const json = await res.json();

  if (json.ok) {

    const r = json.request;

    let extra = '';
    if (r.status === 'Approved' && r.govt_mail) {
      extra = `
        <hr>
        <strong>Government Email:</strong>
        <span class="text-success">${r.govt_mail}</span>
      `;
    }

    document.getElementById('trackResult').innerHTML = `
      <div class="alert alert-info">
        <strong>Status:</strong> ${r.status}<br>
        <strong>Remarks:</strong> ${r.remarks || 'N/A'}<br>
        <strong>Submitted:</strong> ${r.created_at}
        ${extra}
      </div>
    `;

  } else {
      document.getElementById('trackResult').innerHTML =
        `<div class="alert alert-danger">${json.msg}</div>`;
  }
});
</script>

</body>
</html>
