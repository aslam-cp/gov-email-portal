<?php
// src/helpers.php
function json_response($data) {
  header('Content-Type: application/json');
  echo json_encode($data);
  exit;
}
function download_csv($filename, $rows) {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="'.$filename.'"');
  $out = fopen('php://output','w');
  foreach ($rows as $r) fputcsv($out, $r);
  fclose($out);
  exit;
}
