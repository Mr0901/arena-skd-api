<?php

// vercel-php mengeksekusi entrypoint dari /api/index.php sehingga Symfony menganggap '/api'
// sebagai baseUrl dan memotongnya dari pathInfo. Paksa '/index.php' agar rute /api/* terbaca utuh.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__ . '/../public/index.php';
