<?php
session_start();

// Only a logged-in admin may delete
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login/");
    exit;
}

if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../");
    exit;
}

include '../db.php';
$db = new Database();

// Deleting changes data, so it is a POST with a CSRF token, never a GET link
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_token($_POST['csrf_token'] ?? null)) {
    header("Location: categories.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id && $db->delete('categories', 'id = ?', [$id])) {
    header("Location: categories.php?notice=deleted");
    exit;
}

header("Location: categories.php");
exit;
