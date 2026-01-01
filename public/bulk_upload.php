<?php
// public/bulk_upload.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bulk Upload</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-4">
    <h4>Bulk Registration (CSV)</h4>
    <form id="uploadForm" enctype="multipart/form-data">
      <div class="mb-2">
        <input type="file" name="file" accept=".csv" class="form-control" required>
      </div>
      <div class="mb-2">
        <button class="btn btn-primary" type="submit">Upload</button>
        <a href="../assets/eform.csv" class="btn btn-outline-secondary">Download template</a>
      </div>
    </form>
    <div id="msg"></div>
    <hr>
    <h6>Recent Uploaded Files (admin can process from admin panel)</h6>
    <p class="small text-muted">After upload, the admin will process the CSV and mark each row's status. Use admin dashboard to download processed CSV.</p>
  </div>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const fd = new FormData(this);
  const res = await fetch('../src/upload_file.php', {method:'POST', body: fd});
  const json = await res.json();
  if (json.ok) {
    document.getElementById('msg').innerHTML = `<div class="alert alert-success">File uploaded (ID: ${json.file_id}). Admin will process it.</div>`;
    this.reset();
  } else {
    document.getElementById('msg').innerHTML = `<div class="alert alert-danger">${json.msg || 'Upload failed'}</div>`;
  }
});
</script>
</body>
</html>
