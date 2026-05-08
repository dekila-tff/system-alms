<?php
$log = file_get_contents(__DIR__ . '/../storage/logs/laravel.log');
$patterns = ['Sending leave notification (HoD)', 'Sending leave notification (MS)', 'Failed to send HoD notification', 'Failed to send MS notification', 'No user found to notify for leave'];
foreach ($patterns as $p) {
    $found = strpos($log, $p) !== false ? 'FOUND' : 'NOT FOUND';
    echo "$p: $found\n";
}
