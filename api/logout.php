<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/respond.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';

/**
 * 200	Logout successful
 * 405	Invalid request method
 * 500	Unexpected server error
 */

// only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    respond(405, [
        'success' => false,
        'error' => 'Only POST requests are allowed.'
    ]);
}

try {

    $database = new Database();
    $auth = new Auth($database->getConnection());

    $auth->logout();

    respond(200, [
        'success' => true,
        'message' => 'Logout successful.'
    ]);

} catch (Throwable $exception) {

    error_log('Logout failed: ' . $exception->getMessage());

    respond(500, [
        'success' => false,
        'error' => 'Logout failed.'
    ]);
}