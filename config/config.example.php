<?php
// Salin sebagai config.php. File ini harus berada DI LUAR document root public/.
// Jangan commit config.php atau memasukkan kredensial asli ke GitHub.
return [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_name' => 'elibrary',
    'db_user' => 'root',
    'db_password' => '', // Hanya untuk XAMPP lokal. Hosting: isi kredensial database.
    'db_socket' => '',
    'timezone' => 'Asia/Jakarta',
    'cookie_secure' => false, // WAJIB true pada hosting HTTPS.
    // Buat token acak: php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
    // Masukkan token yang sama pada form setup.php; setelah instalasi, kosongkan.
    'setup_token' => '',
];
