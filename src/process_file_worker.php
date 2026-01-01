<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/ticket.php';

if (!isset($file_id)) die("No File Id");

/* FETCH FILE */
$stmt = $pdo->prepare("SELECT saved_path FROM uploaded_files WHERE id=?");
$stmt->execute([$file_id]);
$file = $stmt->fetch();

if (!$file) die("File not found");

$path = $file['saved_path'];

/* ---- SMART CSV READER ---- */

// Convert UTF-16 to UTF-8 if needed
$raw = file_get_contents($path);
$encoding = mb_detect_encoding($raw, ['UTF-8','UTF-16LE','UTF-16BE','Windows-1252'], true);
if ($encoding !== 'UTF-8') {
    $raw = mb_convert_encoding($raw, 'UTF-8', $encoding);
}

$tmp = tmpfile();
fwrite($tmp, $raw);
rewind($tmp);

/* Auto-detect delimiter */
$headerLine = fgets($tmp);
$delimiter = (substr_count($headerLine, ';') > substr_count($headerLine, ',')) ? ';' : ',';
rewind($tmp);

/* Open parsed stream */
$handle = $tmp;

/* Remove Header */
fgetcsv($handle, 0, $delimiter);

while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {

    if (count(array_filter($row)) === 0) continue;

    $name        = trim($row[0] ?? '');
    $designation = trim($row[1] ?? '');
    $department  = trim($row[2] ?? '');
    $pen_emp_id  = trim($row[3] ?? '');
    $office_addr = trim($row[4] ?? '');
    $location    = trim($row[5] ?? '');
    $district    = trim($row[6] ?? '');
    $mobile      = preg_replace('/\D/','', $row[7] ?? '');

    if (!$name || !$mobile) continue;

    $ticket = generateTicketId($name, $mobile, 'bulk');

    $ins = $pdo->prepare("
        INSERT INTO requests
        (ticket_id,name,designation,department,pen_emp_id,office_address,
         office_location,district,mobile,source,status)
        VALUES (?,?,?,?,?,?,?,?,?, 'bulk','Created')
    ");

    $ins->execute([
        $ticket, $name, $designation, $department,
        $pen_emp_id, $office_addr, $location,
        $district, $mobile
    ]);
}

fclose($handle);

/* Mark completed */
$pdo->prepare("UPDATE uploaded_files SET status='Processed' WHERE id=?")
     ->execute([$file_id]);
