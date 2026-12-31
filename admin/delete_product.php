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
    header("Location: products.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

$product = $id ? ($db->select('products', 'image_url', 'id = ?', [$id])[0] ?? null) : null;

if ($product && $db->delete('products', 'id = ?', [$id])) {
    // Remove the uploaded image file as well (external image URLs are left alone)
    $image = (string)$product['image_url'];
    if (str_starts_with($image, 'uploads/products/') && is_file('../' . $image)) {
        unlink('../' . $image);
    }


    header("Location: products.php?notice=deleted");
    exit;
}

header("Location: products.php");
exit;
