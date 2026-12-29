<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'users_db';

$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset('utf8mb4');
