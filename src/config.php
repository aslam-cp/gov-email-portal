<?php
// src/config.php
return [
  'db' => [
    'host' => '127.0.0.1',
    'dbname' => 'gov_email_portal',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
  ],
  'uploads_dir' => __DIR__ . '/../public/uploads/',
  'max_upload_size' => 5 * 1024 * 1024, // 5MB
  'ticket_random_digits' => 4
];
