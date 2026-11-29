<?php



// Daftar rute yang diizinkan (whitelist)
$routes = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'user/list' => __DIR__ . '/modules/user/list.php',
    'user/add'  => __DIR__ . '/modules/user/add.php',
    'user/edit' => __DIR__ . '/modules/user/edit.php',
];

// Ambil parameter page dari URL (jika kosong, otomatis ke dashboard)
$page = $_GET['page'] ?? 'dashboard';

// Validasi tipe data & cek apakah rute terdaftar
if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

// Gabungkan layout utama
require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';
