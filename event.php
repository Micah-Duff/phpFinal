<?php
require_once __DIR__ . '/functions/init.php';
$pdo = get_pdo();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
}

include __DIR__ . '/partials/header.php';
?>

<h1></h1>

<form method="post">
    <input type="text" name="name">
    <input type="text" name="email">
    <button type="submit">Register</button>
</form>

<?php include __DIR__ . '/partials/footer.php'; ?>