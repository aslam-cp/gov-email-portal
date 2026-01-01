<?php
require_once __DIR__.'/../src/db.php';

$step = $_GET['step'] ?? 'verify';
$request = null;

if ($step === 'edit') {
    $ticket = $_POST['ticket'] ?? '';
    $mobile = $_POST['mobile'] ?? '';

    if ($ticket && $mobile) {
        $stmt = $pdo->prepare(
          "SELECT * FROM requests WHERE ticket_id=? AND mobile=?"
        );
        $stmt->execute([$ticket, $mobile]);
        $request = $stmt->fetch();

        if (!$request) {
            $error = "Invalid Ticket ID or Mobile Number";
            $step = 'verify';
        }
    }
}

/* ---------- SAVE UPDATED DATA ---------- */
if ($step === 'save') {

    $id = $_POST['id'];

    $stmt = $pdo->prepare(
      "UPDATE requests SET
        name=?,
        pen_emp_id=?,
        registered_mobile=?,
        communication_mobile=?,
        communication_mail=?
      WHERE id=?"
    );

    $stmt->execute([
        $_POST['name'],
        $_POST['pen_emp_id'],
        $_POST['registered_mobile'],
        $_POST['communication_mobile'],
        $_POST['communication_mail'],
        $id
    ]);

    $success = true;
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Update Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card p-4">

    <h4>Update Your Request</h4>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif ?>

    <?php if (!empty($success)): ?>

      <div class="alert alert-success">
        ✅ Your request has been updated successfully
      </div>

      <a href="index.php" class="btn btn-primary">Back to Home</a>

    <?php elseif ($step === 'verify'): ?>

      <!-- VERIFY FORM -->
      <form method="post" action="?step=edit">
        <div class="row g-2">
          <div class="col-md-6">
            <input class="form-control" name="ticket"
                   placeholder="Ticket ID" required>
          </div>
          <div class="col-md-6">
            <input class="form-control" name="mobile"
                   placeholder="Mobile used during registration" required>
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary">Verify Request</button>
          <a class="btn btn-secondary" href="index.php">Cancel</a>
        </div>
      </form>

    <?php elseif ($step === 'edit'): ?>

      <!-- UPDATE FORM -->
      <form method="post" action="?step=save">

        <input type="hidden" name="id" value="<?= $request['id'] ?>">

        <div class="row g-2">

          <div class="col-md-6">
            <label>Name</label>
            <input class="form-control" name="name"
                   value="<?= htmlspecialchars($request['name']) ?>" required>
          </div>

          <div class="col-md-6">
            <label>PEN / Emp ID</label>
            <input class="form-control" name="pen_emp_id"
                   value="<?= htmlspecialchars($request['pen_emp_id']) ?>">
          </div>

          <div class="col-md-6">
            <label>Registered Mobile</label>
            <input class="form-control" name="registered_mobile"
                   value="<?= htmlspecialchars($request['registered_mobile']) ?>">
          </div>

          <div class="col-md-6">
            <label>Communication Mobile</label>
            <input class="form-control" name="communication_mobile"
                   value="<?= htmlspecialchars($request['communication_mobile']) ?>">
          </div>

          <div class="col-md-12">
            <label>Communication Email</label>
            <input class="form-control" name="communication_mail"
                   value="<?= htmlspecialchars($request['communication_mail']) ?>">
          </div>

        </div>

        <div class="mt-3">
          <button class="btn btn-success">
            Save Changes
          </button>

          <a class="btn btn-secondary" href="index.php">
            Cancel
          </a>
        </div>

      </form>

    <?php endif ?>

  </div>
</div>

</body>
</html>
