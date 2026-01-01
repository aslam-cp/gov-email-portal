<?php
// src/public_submit.php
require __DIR__ . '/db.php';
require __DIR__ . '/ticket.php';
require __DIR__ . '/helpers.php';

$data = $_POST; // production: validate each field carefully

$name   = trim($data['name'] ?? '');
$mobile = preg_replace('/\D+/', '', $data['mobile'] ?? '');

if (!$name || !$mobile) {
    json_response(['ok' => false, 'msg' => 'Name & mobile required']);
}

// Generate ticket: Single Request
$ticket = generateTicketId($name, $mobile, 'single');

$stmt = $pdo->prepare("INSERT INTO requests 
    (ticket_id, name, designation, department, pen_emp_id, office_address, office_location, district, mobile, dob, retirement_date, preferred_mail, communication_mail, communication_mobile, registered_mobile, source) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'single')");

$stmt->execute([
    $ticket,
    $name,
    $data['designation'] ?? null,
    $data['department'] ?? null,
    $data['pen_emp_id'] ?? null,
    $data['office_address'] ?? null,
    $data['office_location'] ?? null,
    $data['district'] ?? null,
    $mobile,
    $data['dob'] ?? null,
    $data['retirement_date'] ?? null,
    $data['preferred_mail'] ?? null,
    $data['communication_mail'] ?? null,
    $data['communication_mobile'] ?? null,
    $data['registered_mobile'] ?? null
]);

json_response(['ok' => true, 'ticket' => $ticket]);
