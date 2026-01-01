<?php
require_once __DIR__.'/db.php';

$ticket = $_POST['ticket'] ?? '';
$mobile = $_POST['mobile'] ?? '';

$sql = "SELECT * FROM requests WHERE ticket_id=? AND mobile=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ticket, $mobile]);
$row = $stmt->fetch();

if (!$row) {
    echo json_encode(['ok'=>false, 'msg'=>'Request not found']);
    exit;
}

/* ===== IF APPROVED – CREATE GOV EMAIL ===== */
if ($row['status'] === 'Approved') {

    if (!$row['govt_mail']) {

        // ---- USE PREFERRED MAIL NAME INSTEAD OF TICKET ----
        $username = $row['preferred_mail'];

        // fallback if preferred mail is empty
        if (!$username) {
            $username = strtolower($row['ticket_id']);
        }

        // clean username (safety)
        $username = strtolower(preg_replace('/[^a-z0-9._-]/','',$username));

        // get department shortcode
        $d = $pdo->prepare("SELECT shortcode FROM departments WHERE name=?");
        $d->execute([$row['department']]);
        $dept = $d->fetch();

        $code = strtolower($dept['shortcode']);

if (!$code) {
    echo json_encode(['ok'=>false,'msg'=>'Department shortcode not set in database']);
    exit;
}


        // create govt mail
        $email = $username . '@' . $code . '.kerala.gov.in';

        // save email
        $up = $pdo->prepare("UPDATE requests SET govt_mail=? WHERE id=?");
        $up->execute([$email, $row['id']]);

        $row['govt_mail'] = $email;
    }
}

echo json_encode(['ok'=>true, 'request'=>$row]);
