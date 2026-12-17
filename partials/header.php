<!DOCTYPE html>
<html>
<head>
    <title>Event Planner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<nav>
    <a href="<?= BASE_URL ?>/index.php">Events</a>
    <?php if (is_admin_logged_in()): ?>
        <a href="<?= BASE_URL ?>/admin/index.php">Dashboard</a>
        <a href="<?= BASE_URL ?>/admin/registrations.php">Registrations</a>
        <a href="<?= BASE_URL ?>/logout.php">Log-out</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>/login.php">Admin Login</a>
    <?php endif; ?> 
</nav>
<main>