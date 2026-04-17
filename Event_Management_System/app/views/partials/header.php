<?php
$authUser = currentUser();
$flashMessages = consumeFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Event Management System') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<div class="page-shell">
    <header class="site-header">
        <a class="brand" href="index.php">
            <span class="brand-mark">EMS</span>
            <span>
                <strong>EventSphere</strong>
                <small>Professional event operations</small>
            </span>
        </a>

        <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false">Menu</button>

        <nav class="site-nav" data-menu>
            <a href="index.php">Home</a>
            <a href="index.php?page=events">Events</a>
            <?php if ($authUser): ?>
                <a href="index.php?page=dashboard">Dashboard</a>
                <?php if (isOrganizer()): ?>
                    <a href="index.php?page=event-create">Create Event</a>
                <?php endif; ?>
                <a href="index.php?page=logout">Logout</a>
            <?php else: ?>
                <a href="index.php?page=login">Login</a>
                <a class="nav-pill" href="index.php?page=register">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php foreach ($flashMessages as $flash): ?>
            <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endforeach; ?>
