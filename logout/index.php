<?php
session_start();

include '../db.php';

// A plain HTML form (the admin panel) asks to be redirected instead of a JSON answer
$wantsRedirect = !empty($_POST['redirect']);

if (!$wantsRedirect) {
    header('Content-Type: application/json');
}

// Ensure the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method. Only POST is allowed.'
    ]);
    exit;
}

// Validate the CSRF token to prevent cross-site request forgery
if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    if ($wantsRedirect) {
        header('Location: ../');
        exit;
    }

    echo json_encode([
        'success' => false,
        'message' => 'Invalid CSRF token.'
    ]);
    exit;
}

// Clear all session variables
$_SESSION = [];

// Destroy the session completely
session_destroy();

if ($wantsRedirect) {
    header('Location: ../login/');
    exit;
}

// Return a success response
echo json_encode([
    'success' => true,
    'message' => 'Logged out successfully.'
]);
exit;
