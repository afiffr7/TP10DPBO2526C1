<?php

// Konfigurasi kredensial koneksi database MySQL
$host = 'localhost';
$database = 'dbtp10';
$username = 'root';
$password = '';

$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

// Inisialisasi PDO dengan mode exception untuk error dan hasil fetch associative array
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
