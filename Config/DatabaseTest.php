<?php

// panggil file
require_once __DIR__ . '/Database.php';

// panggil koneksi ke database mysql
$db = \Config\Database::getConnection();
echo "Sukses membuat koneksi ke database"; // tampilkan pesan
