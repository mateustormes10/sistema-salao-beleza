<?php
/**
 * BellezaPro - Front Controller
 */

require_once __DIR__ . '/app/bootstrap.php';

use App\Core\Auth;

Auth::startSession();

// Security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$router = require __DIR__ . '/routes/web.php';
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
