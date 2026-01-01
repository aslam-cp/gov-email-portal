<?php
require_once __DIR__ . '/../../src/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* FETCH ALL REQUESTS */
$stmt = $pdo->query("SELECT 
    ticket_id,
    name,
    designation,
    department,
    district,
    pen_emp_id,
    office_address,
    office_location,
    mobile,
    preferred_mail,
    communication_mail,
    communication_mobile,
    registered_mobile,
    status,
    remarks,
    govt_mail,
    source,
    created_at
FROM requests
ORDER BY created_at DESC");

$rows = $stmt->fetchAll();

/* SET CSV DOWNLOAD HEADERS */
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="gov_email_full_report.csv"');

/* OPEN CSV OUTPUT */
$out = fopen("php://output", "w");

/* HEADERS */
fputcsv($out, [
    'Ticket ID',
    'Full Name',
    'Designation',
    'Department',
    'District',
    'PEN / Emp ID',
    'Office Address',
    'Office Location',
    'Mobile',
    'Preferred Mail',
    'Communication Mail',
    'Communication Mobile',
    'Registered Mobile',
    'Status',
    'Remarks',
    'Government Email',
    'Source',
    'Submitted On'
]);

/* FORMAT FUNCTION
   Forces Excel to treat numbers as TEXT */
function xlText($val) {
    if ($val === null || $val === '') return '';
    return '="'.str_replace('"','""',$val).'"';
}

/* DATA ROWS */
foreach ($rows as $r) {

    fputcsv($out, [
        $r['ticket_id'],
        $r['name'],
        $r['designation'],
        $r['department'],
        $r['district'],
        xlText($r['pen_emp_id']),          // FIXED
        $r['office_address'],
        $r['office_location'],
        xlText($r['mobile']),              // FIXED
        $r['preferred_mail'],
        $r['communication_mail'],
        xlText($r['communication_mobile']),// FIXED
        xlText($r['registered_mobile']),   // FIXED
        $r['status'],
        $r['remarks'],
        $r['govt_mail'],
        strtoupper($r['source']),
        $r['created_at']
    ]);
}

fclose($out);
exit;
