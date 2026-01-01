<?php
// src/ticket.php

function generateTicketId($name, $mobile, $source)
{
    $prefix = ($source === 'bulk') ? 'BR' : 'SR';

    // first 3 letters of name
    $nameClean = strtoupper(preg_replace('/[^A-Za-z]/', '', $name));
    $name3 = substr($nameClean, 0, 3);
    $name3 = str_pad($name3, 3, 'X');

    // last 4 digits of mobile
    $digits   = preg_replace('/\D/', '', $mobile);
    $mobile4  = substr($digits, -4);

    return "{$prefix}-{$name3}-{$mobile4}";
}
