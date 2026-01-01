<?php // public/index.php ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Gov Email Allocation Portal</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap UI Styling (No HTML changes required) -->
  <style>
/* ===== BASE ===== */
body{
    background:
        linear-gradient(rgba(248,250,252,.95),rgba(248,250,252,.95)),
        url("assets/image/logo.png");
    background-repeat:no-repeat;
    background-position:center;
    background-size:450px;
    font-family:"Segoe UI",Roboto,Arial,sans-serif;
}

/* ===== FAKE HEADER (CSS ONLY) ===== */
body::before{
    content:"Government of Kerala  |  Email Allocation Portal";
    display:block;
    background:#0f172a;
    color:#fff;
    padding:14px 20px;
    font-size:0.95rem;
    font-weight:600;
    letter-spacing:.4px;
    text-align:center;
}

/* ===== FAKE FOOTER (CSS ONLY) ===== */
body::after{
    content:"© Government of Kerala – All Rights Reserved";
    display:block;
    margin-top:40px;
    padding:14px;
    text-align:center;
    font-size:0.85rem;
    color:#475569;
}

/* ===== CARD ===== */
.container{ max-width:760px; }

.card{
    border-radius:10px;
    border:1px solid #e2e8f0;
    background:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* ===== TEXT ===== */
h2{
    font-weight:700;
    color:#0f172a;
    text-align:center;
    letter-spacing:.4px;
}

.text-muted{
    text-align:center;
    font-size:.95rem;
}

/* ===== BUTTONS ===== */
.btn{
    border-radius:6px;
    font-weight:600;
    padding:10px 18px;
    min-width:190px;
    font-size:.85rem;
    text-transform:uppercase;
    letter-spacing:.4px;
}

.btn-primary{ background:#1d4ed8;border:none; }
.btn-secondary{ background:#475569;border:none; }
.btn-warning{ background:#b45309;border:none;color:#fff; }

.btn-outline-dark{
    border:1px solid #334155;
    color:#334155;
}

/* ===== MOVE ADMIN LOGIN TO TOP RIGHT ===== */
a.btn-outline-dark.ms-auto{
    position: fixed;
    top: 18px;
    right: 20px;
    z-index: 999;
    background: #ffffff;
}

/* ===== HOVER ===== */
.btn:hover{
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(0,0,0,.12);
}

/* ===== LINKS ===== */
.track-link{
    display:block;
    text-align:center;
    font-weight:600;
    color:#1d4ed8;
}

/* ===== MOBILE ===== */
@media(max-width:575px){
    a.btn-outline-dark.ms-auto{
        top: 70px;
        right: 12px;
        min-width:auto;
        padding:8px 14px;
        font-size:.75rem;
    }

    .btn{ width:100%; }
}
</style>

</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card p-4">

    <h2 class="mb-3">Government Email Allocation Portal</h2>

    <p class="text-muted">
        Choose to submit a single request or upload a bulk CSV file.
    </p>

    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="single_request.php">
            Single Registration
        </a>

        <a class="btn btn-secondary" href="bulk_upload.php">
            Bulk Registration (CSV)
        </a>

        <a class="btn btn-warning" href="update_request.php">
            Update Request
        </a>

        <a class="btn btn-outline-dark ms-auto" href="admin/login.php">
            Admin Login
        </a>
    </div>

    <hr>

    <a href="track_status.php" class="track-link">
        Track Request using Ticket ID
    </a>

  </div>
</div>

</body>
</html>
