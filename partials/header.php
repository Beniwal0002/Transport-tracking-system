<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? APP_NAME); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Transport Tracker</a>
        <div class="d-flex gap-2">
            <?php if (is_admin_logged_in()): ?>
                <a href="/admin/dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
                <a href="/admin/logout.php" class="btn btn-warning btn-sm">Logout</a>
            <?php else: ?>
                <a href="/admin/login.php" class="btn btn-outline-light btn-sm">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="py-4">
