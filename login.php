<?php
require_once __DIR__ . '/functions/init.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
}

include __DIR__ . '/partials/header.php';
?>

<form method="post">
    <input type="text" name="username">
    <input type="password" name="password">
    <button type="submit">Log in</button>
</form>

<?php include __DIR__ . '/partials/footer.php'; ?>