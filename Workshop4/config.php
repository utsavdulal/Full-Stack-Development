<?php
// Replace YOUR_DATABASE_PASSWORD with the password from your college login email.
// The database name and username below are based on your phpMyAdmin screenshot.
if (PHP_SAPI === 'cli-server') {
    // Local PHP server: connect through the SSH tunnel on port 3307.
    $host = '127.0.0.1;port=3307';
} else {
    // College hosting server.
    $host = 'localhost';
}

$db = 'np02cs4a250097';
$user = 'np02cs4a250097';
$pass = 'qhCo9s7kHTG2cf';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";